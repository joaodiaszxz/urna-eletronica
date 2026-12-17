<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\Voter;
use App\Models\Vote;
use PDO;
use RuntimeException;

final class VotingService
{
    public function __construct(
        private PDO $db,
        private Election $elections,
        private Candidate $candidates,
        private Voter $voters,
        private Vote $votes
    ) {
    }

    public function cast(int $electionId, int $voterId, ?int $candidateId, string $type): void
    {
        if (!in_array($type, ['VALIDO', 'BRANCO', 'NULO'], true)) {
            throw new RuntimeException('Tipo de voto inválido.');
        }
        if (($type === 'VALIDO') !== ($candidateId !== null)) {
            throw new RuntimeException('A escolha não corresponde ao tipo de voto.');
        }

        $this->db->beginTransaction();
        try {
            $election = $this->elections->findByIdForUpdate($electionId);
            $voter = $this->voters->findForUpdate($voterId, $electionId);
            if (!$election || $election['status'] !== 'EM_ANDAMENTO') {
                throw new RuntimeException('A eleição não está recebendo votos.');
            }
            if (!$voter || $voter['status'] !== 'ATIVO' || (bool) $voter['votou']) {
                throw new RuntimeException('Eleitor não habilitado ou voto já registrado.');
            }
            if ($candidateId !== null && !$this->candidates->belongsToElection($candidateId, $electionId)) {
                throw new RuntimeException('Candidato não pertence à eleição selecionada.');
            }

            $this->votes->create($electionId, $voterId, $candidateId, $type);
            $this->voters->markVoted($voterId);
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
