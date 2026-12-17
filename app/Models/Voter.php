<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Voter
{
    public function __construct(private PDO $db)
    {
    }

    public function findByIdentifier(string $identifier, int $electionId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, identificador, nome, senha_hash, status, votou, eleicao_id
             FROM eleitores WHERE identificador = :identificador AND eleicao_id = :eleicao_id LIMIT 1'
        );
        $statement->execute(['identificador' => $identifier, 'eleicao_id' => $electionId]);
        $voter = $statement->fetch();
        return $voter ?: null;
    }

    public function findByIdForElection(int $voterId, int $electionId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, nome, status, votou, eleicao_id FROM eleitores
             WHERE id = :id AND eleicao_id = :eleicao_id LIMIT 1'
        );
        $statement->execute(['id' => $voterId, 'eleicao_id' => $electionId]);
        $voter = $statement->fetch();
        return $voter ?: null;
    }

    public function findForUpdate(int $voterId, int $electionId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, status, votou, eleicao_id FROM eleitores
             WHERE id = :id AND eleicao_id = :eleicao_id FOR UPDATE'
        );
        $statement->execute(['id' => $voterId, 'eleicao_id' => $electionId]);
        $voter = $statement->fetch();
        return $voter ?: null;
    }

    public function markVoted(int $voterId): void
    {
        $statement = $this->db->prepare('UPDATE eleitores SET votou = TRUE WHERE id = :id');
        $statement->execute(['id' => $voterId]);
    }
}
