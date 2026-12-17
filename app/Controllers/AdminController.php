<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Support;
use PDO;
use PDOException;

final class AdminController
{
    public function __construct(private PDO $db)
    {
    }

    public function index(): void
    {
        $this->requireAdmin();
        $elections = $this->db->query('SELECT id, nome, descricao, status FROM eleicoes ORDER BY id DESC')->fetchAll();
        $parties = $this->db->query('SELECT id, nome, sigla, numero FROM partidos ORDER BY numero')->fetchAll();
        $candidates = $this->db->query(
            'SELECT c.id, c.nome, c.numero, c.cargo, c.foto, c.eleicao_id, c.partido_id,
                    e.nome AS eleicao, p.sigla
             FROM candidatos c JOIN eleicoes e ON e.id = c.eleicao_id
             JOIN partidos p ON p.id = c.partido_id ORDER BY e.id DESC, c.numero'
        )->fetchAll();
        $error = Support::takeFlash('error');
        $success = Support::takeFlash('success');
        require dirname(__DIR__) . '/Views/admin.php';
    }

    public function action(): void
    {
        Support::verifyCsrf();
        $this->requireAdmin();
        $action = (string) ($_POST['action'] ?? '');
        try {
            switch ($action) {
                case 'create-election':
                    $statement = $this->db->prepare('INSERT INTO eleicoes (nome, descricao) VALUES (:nome, :descricao)');
                    $statement->execute([
                        'nome' => $this->requiredText('name', 140),
                        'descricao' => $this->requiredText('description', 2000),
                    ]);
                    break;
                case 'update-election':
                    $statusInput = $_POST['status'] ?? null;
                    $status = is_string($statusInput) ? $statusInput : '';
                    if (!in_array($status, ['RASCUNHO', 'EM_ANDAMENTO', 'ENCERRADA'], true)) {
                        throw new \RuntimeException('Status de eleição inválido.');
                    }
                    $statement = $this->db->prepare(
                        'UPDATE eleicoes SET nome = :nome, descricao = :descricao, status = :status
                         WHERE id = :id'
                    );
                    $statement->execute([
                        'nome' => $this->requiredText('name', 140),
                        'descricao' => $this->requiredText('description', 2000),
                        'status' => $status,
                        'id' => $this->positiveId('id'),
                    ]);
                    break;
                case 'delete-election':
                    $statement = $this->db->prepare('DELETE FROM eleicoes WHERE id = :id');
                    $statement->execute(['id' => $this->positiveId('id')]);
                    break;
                case 'create-party':
                case 'update-party':
                    $values = [
                        'nome' => $this->requiredText('name', 120),
                        'sigla' => strtoupper($this->requiredText('acronym', 12)),
                        'numero' => $this->positiveId('number'),
                    ];
                    if ($action === 'create-party') {
                        $statement = $this->db->prepare(
                            'INSERT INTO partidos (nome, sigla, numero) VALUES (:nome, :sigla, :numero)'
                        );
                    } else {
                        $values['id'] = $this->positiveId('id');
                        $statement = $this->db->prepare(
                            'UPDATE partidos SET nome = :nome, sigla = :sigla, numero = :numero WHERE id = :id'
                        );
                    }
                    $statement->execute($values);
                    break;
                case 'delete-party':
                    $statement = $this->db->prepare('DELETE FROM partidos WHERE id = :id');
                    $statement->execute(['id' => $this->positiveId('id')]);
                    break;
                case 'create-candidate':
                case 'update-candidate':
                    $values = [
                        'nome' => $this->requiredText('name', 120),
                        'numero' => $this->positiveId('number'),
                        'cargo' => $this->requiredText('cargo', 80),
                        'foto' => $this->avatarPath(),
                        'partido_id' => $this->positiveId('party_id'),
                        'eleicao_id' => $this->positiveId('election_id'),
                    ];
                    if ($action === 'create-candidate') {
                        $statement = $this->db->prepare(
                            'INSERT INTO candidatos (nome, numero, cargo, foto, partido_id, eleicao_id)
                             VALUES (:nome, :numero, :cargo, :foto, :partido_id, :eleicao_id)'
                        );
                    } else {
                        $values['id'] = $this->positiveId('id');
                        $statement = $this->db->prepare(
                            'UPDATE candidatos SET nome = :nome, numero = :numero, cargo = :cargo, foto = :foto,
                             partido_id = :partido_id, eleicao_id = :eleicao_id WHERE id = :id'
                        );
                    }
                    $statement->execute($values);
                    break;
                case 'delete-candidate':
                    $statement = $this->db->prepare('DELETE FROM candidatos WHERE id = :id');
                    $statement->execute(['id' => $this->positiveId('id')]);
                    break;
                default:
                    throw new \RuntimeException('Ação administrativa não reconhecida.');
            }
            Support::flash('success', 'Operação administrativa concluída.');
        } catch (PDOException $exception) {
            if ((string) $exception->getCode() === '23000') {
                Support::flash('error', 'Não foi possível salvar: número, sigla ou registro relacionado já existe.');
            } else {
                error_log('Falha em operação administrativa: ' . $exception->getMessage());
                Support::flash('error', 'A operação não foi concluída por um erro no banco de dados.');
            }
        } catch (\RuntimeException $exception) {
            Support::flash('error', $exception->getMessage());
        }
        Support::redirect('admin');
    }

    private function requireAdmin(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user) || ($user['role'] ?? '') !== 'ADMIN') {
            Support::flash('error', 'Acesso restrito à administração fictícia.');
            Support::redirect('login');
        }
    }

    private function requiredText(string $key, int $maxLength): string
    {
        $input = $_POST[$key] ?? null;
        if (!is_string($input)) {
            throw new \RuntimeException('Um campo obrigatório está vazio ou excede o limite permitido.');
        }
        $value = trim($input);
        if ($value === '' || mb_strlen($value) > $maxLength) {
            throw new \RuntimeException('Um campo obrigatório está vazio ou excede o limite permitido.');
        }
        return $value;
    }

    private function positiveId(string $key): int
    {
        $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
        if ($value === false || $value === null || $value < 1) {
            throw new \RuntimeException('Identificador ou número deve ser um inteiro positivo.');
        }
        return $value;
    }

    private function avatarPath(): ?string
    {
        $value = $_POST['foto'] ?? '';
        if (!is_string($value) || !in_array($value, ['', '/assets/avatars/ana.svg', '/assets/avatars/bruno.svg'], true)) {
            throw new \RuntimeException('Selecione um avatar fictício permitido.');
        }
        return $value === '' ? null : $value;
    }
}
