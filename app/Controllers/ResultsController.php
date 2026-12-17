<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Support;
use App\Models\Election;

final class ResultsController
{
    public function __construct(private Election $elections)
    {
    }

    public function index(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user) || ($user['role'] ?? '') !== 'ADMIN') {
            Support::flash('error', 'A apuração está disponível somente para a administração fictícia.');
            Support::redirect('login');
        }
        $result = $this->elections->results();
        require dirname(__DIR__) . '/Views/results.php';
    }
}
