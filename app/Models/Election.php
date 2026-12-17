<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Election
{
    public function __construct(private PDO $db)
    {
    }

    public function current(): ?array
    {
        $statement = $this->db->query(
            "SELECT id, nome, descricao, status FROM eleicoes
             WHERE status = 'EM_ANDAMENTO' ORDER BY id DESC LIMIT 1"
        );
        $election = $statement->fetch();
        return $election ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, status FROM eleicoes WHERE id = :id');
        $statement->execute(['id' => $id]);
        $election = $statement->fetch();
        return $election ?: null;
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, status FROM eleicoes WHERE id = :id FOR UPDATE');
        $statement->execute(['id' => $id]);
        $election = $statement->fetch();
        return $election ?: null;
    }

    public function results(): array
    {
        $statement = $this->db->query(
            "SELECT e.id, e.nome, e.status,
                    COUNT(v.id) AS total_votos,
                    SUM(v.tipo = 'VALIDO') AS validos,
                    SUM(v.tipo = 'BRANCO') AS brancos,
                    SUM(v.tipo = 'NULO') AS nulos
             FROM eleicoes e LEFT JOIN votos v ON v.eleicao_id = e.id
             GROUP BY e.id ORDER BY e.id DESC LIMIT 1"
        );
        $result = $statement->fetch();
        if (!$result) {
            return [];
        }

        $candidateQuery = $this->db->prepare(
            "SELECT c.nome, c.numero, p.sigla, COUNT(v.id) AS votos
             FROM candidatos c
             JOIN partidos p ON p.id = c.partido_id
             LEFT JOIN votos v ON v.candidato_id = c.id AND v.tipo = 'VALIDO'
             WHERE c.eleicao_id = :eleicao_id
             GROUP BY c.id ORDER BY c.numero"
        );
        $candidateQuery->execute(['eleicao_id' => $result['id']]);
        $result['candidatos'] = $candidateQuery->fetchAll();
        return $result;
    }
}
