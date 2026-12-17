<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\ResultsController;
use App\Controllers\VotingController;
use App\Core\Database;
use App\Models\AdminUser;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Voter;
use App\Models\Vote;
use App\Services\VotingService;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $path = dirname(__DIR__) . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), "\"'");
        if (preg_match('/^[A-Z][A-Z0-9_]*$/', $key)) {
            putenv($key . '=' . $value);
        }
    }
}

session_set_cookie_params([
    'httponly' => true,
    'secure' => getenv('SESSION_SECURE_COOKIE') === 'true',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

try {
    $db = Database::connection();
    $elections = new Election($db);
    $voters = new Voter($db);
    $candidates = new Candidate($db);
    $votes = new Vote($db);
    $auth = new AuthController($elections, $voters, new AdminUser($db));
    $voting = new VotingController(
        $elections,
        $candidates,
        $voters,
        new VotingService($db, $elections, $candidates, $voters, $votes)
    );
    $admin = new AdminController($db);
    $results = new ResultsController($elections);
    $route = trim((string) ($_GET['r'] ?? 'login'), '/');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    $routes = [
        'GET login' => [$auth, 'loginForm'],
        'POST login' => [$auth, 'login'],
        'POST logout' => [$auth, 'logout'],
        'GET vote' => [$voting, 'show'],
        'POST vote/select' => [$voting, 'selectCandidate'],
        'POST vote/blank' => [$voting, 'selectBlank'],
        'POST vote/null' => [$voting, 'selectNull'],
        'POST vote/confirm' => [$voting, 'confirm'],
        'GET admin' => [$admin, 'index'],
        'POST admin/action' => [$admin, 'action'],
        'GET results' => [$results, 'index'],
    ];
    $handler = $routes[$method . ' ' . $route] ?? null;
    if (!$handler) {
        http_response_code(404);
        echo 'Página não encontrada.';
    } else {
        $handler[0]->{$handler[1]}();
    }
} catch (Throwable $exception) {
    error_log('Erro de aplicação: ' . $exception->getMessage());
    http_response_code(500);
    echo 'Ocorreu um erro interno. Verifique a configuração local e os registros do servidor.';
}
