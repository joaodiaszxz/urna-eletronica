<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Vote
{
    public function __construct(private PDO $db)
    {
    }

    public function create(int $electionId, int $voterId, ?int $candidateId, string $type): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO votos (eleicao_id, eleitor_id, candidato_id, tipo)
             VALUES (:eleicao_id, :eleitor_id, :candidato_id, :tipo)'
        );
        $statement->execute([
            'eleicao_id' => $electionId,
            'eleitor_id' => $voterId,
            'candidato_id' => $candidateId,
            'tipo' => $type,
        ]);
    }
}
