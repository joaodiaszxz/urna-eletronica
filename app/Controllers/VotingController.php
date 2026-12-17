<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Support;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Voter;
use App\Services\VotingService;
use RuntimeException;

final class VotingController
{
    public function __construct(
        private Election $elections,
        private Candidate $candidates,
        private Voter $voters,
        private VotingService $votingService
    ) {
    }

    public function show(): void
    {
        $user = $this->requireVoter();
        $election = $this->elections->current();
        $voter = $this->voters->findByIdForElection($user['id'], $user['election_id']);
        if (!$election || (int) $election['id'] !== $user['election_id'] || !$voter
            || $voter['status'] !== 'ATIVO' || (bool) $voter['votou']) {
            unset($_SESSION['pending_vote']);
            Support::flash('error', 'A votação não está disponível para este eleitor.');
            Support::redirect('login');
        }

        $pending = $_SESSION['pending_vote'] ?? null;
        $error = Support::takeFlash('error');
        require dirname(__DIR__) . '/Views/vote.php';
    }

    public function selectCandidate(): void
    {
        Support::verifyCsrf();
        $user = $this->requireVoter();
        $number = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT);
        $election = $this->elections->current();
        $candidate = ($number !== false && $number !== null && $election
            && (int) $election['id'] === $user['election_id'])
            ? $this->candidates->findByNumber($user['election_id'], $number) : null;

        if (!$candidate) {
            Support::flash('error', 'Número inválido: candidato fictício não encontrado.');
            Support::redirect('vote');
        }
        $_SESSION['pending_vote'] = [
            'type' => 'VALIDO',
            'candidate_id' => (int) $candidate['id'],
            'name' => $candidate['nome'],
            'number' => (int) $candidate['numero'],
            'party' => $candidate['partido'],
            'sigla' => $candidate['sigla'],
            'foto' => $candidate['foto'],
        ];
        Support::redirect('vote');
    }

    public function selectSpecial(string $type): void
    {
        Support::verifyCsrf();
        $this->requireVoter();
        if (!in_array($type, ['BRANCO', 'NULO'], true)) {
            http_response_code(404);
            exit('Opção não encontrada.');
        }
        $_SESSION['pending_vote'] = ['type' => $type, 'candidate_id' => null];
        Support::redirect('vote');
    }

    public function selectBlank(): void
    {
        $this->selectSpecial('BRANCO');
    }

    public function selectNull(): void
    {
        $this->selectSpecial('NULO');
    }

    public function confirm(): void
    {
        Support::verifyCsrf();
        $user = $this->requireVoter();
        $pending = $_SESSION['pending_vote'] ?? null;
        if (!is_array($pending) || !in_array($pending['type'] ?? '', ['VALIDO', 'BRANCO', 'NULO'], true)) {
            Support::flash('error', 'Escolha ou informe um voto antes de confirmar.');
            Support::redirect('vote');
        }
        try {
            $candidateId = $pending['type'] === 'VALIDO' ? (int) $pending['candidate_id'] : null;
            $this->votingService->cast($user['election_id'], $user['id'], $candidateId, $pending['type']);
        } catch (RuntimeException $exception) {
            Support::flash('error', $exception->getMessage());
            Support::redirect('vote');
        } catch (\PDOException $exception) {
            Support::flash('error', 'Não foi possível registrar o voto. Ele não foi confirmado; procure o responsável pela demonstração.');
            Support::redirect('vote');
        }
        unset($_SESSION['pending_vote']);
        $_SESSION['user']['has_voted'] = true;
        require dirname(__DIR__) . '/Views/thanks.php';
    }

    private function requireVoter(): array
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user) || ($user['role'] ?? '') !== 'VOTER') {
            Support::flash('error', 'Entre com um eleitor fictício habilitado para continuar.');
            Support::redirect('login');
        }
        return $user;
    }
}
