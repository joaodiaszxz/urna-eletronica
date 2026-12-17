<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Candidate
{
    public function __construct(private PDO $db)
    {
    }

    public function findByNumber(int $electionId, int $number): ?array
    {
        $statement = $this->db->prepare(
            'SELECT c.id, c.nome, c.numero, c.cargo, c.foto, p.nome AS partido, p.sigla
             FROM candidatos c JOIN partidos p ON p.id = c.partido_id
             WHERE c.eleicao_id = :eleicao_id AND c.numero = :numero LIMIT 1'
        );
        $statement->execute(['eleicao_id' => $electionId, 'numero' => $number]);
        $candidate = $statement->fetch();
        return $candidate ?: null;
    }

    public function belongsToElection(int $candidateId, int $electionId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM candidatos WHERE id = :id AND eleicao_id = :eleicao_id'
        );
        $statement->execute(['id' => $candidateId, 'eleicao_id' => $electionId]);
        return (bool) $statement->fetchColumn();
    }
}
