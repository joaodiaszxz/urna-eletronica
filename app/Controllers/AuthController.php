<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Support;
use App\Models\AdminUser;
use App\Models\Election;
use App\Models\Voter;

final class AuthController
{
    public function __construct(
        private Election $elections,
        private Voter $voters,
        private AdminUser $admins
    ) {
    }

    public function loginForm(): void
    {
        if (!empty($_SESSION['user'])) {
            Support::redirect($_SESSION['user']['role'] === 'ADMIN' ? 'admin' : 'vote');
        }
        require dirname(__DIR__) . '/Views/login.php';
    }

    public function login(): void
    {
        Support::verifyCsrf();
        $identifierInput = $_POST['identifier'] ?? null;
        $passwordInput = $_POST['password'] ?? null;
        if (!is_string($identifierInput) || !is_string($passwordInput)) {
            Support::flash('error', 'Informe o identificador e a senha fictícios.');
            Support::redirect('login');
        }
        $identifier = trim($identifierInput);
        $password = $passwordInput;
        if ($identifier === '' || $password === '' || strlen($identifier) > 190) {
            Support::flash('error', 'Informe o identificador e a senha fictícios.');
            Support::redirect('login');
        }

        $admin = $this->admins->findByEmail($identifier);
        if ($admin && password_verify($password, $admin['senha_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $admin['id'],
                'name' => $admin['nome'],
                'role' => 'ADMIN',
            ];
            Support::redirect('admin');
        }

        $election = $this->elections->current();
        $voter = $election ? $this->voters->findByIdentifier($identifier, (int) $election['id']) : null;
        if ($election && $voter
            && password_verify($password, $voter['senha_hash'])
            && $voter['status'] === 'ATIVO' && !(bool) $voter['votou']) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $voter['id'],
                'name' => $voter['nome'],
                'role' => 'VOTER',
                'election_id' => (int) $voter['eleicao_id'],
            ];
            Support::redirect('vote');
        }

        Support::flash('error', 'Não foi possível autenticar ou habilitar este usuário para votação.');
        Support::redirect('login');
    }

    public function logout(): void
    {
        Support::verifyCsrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Support::redirect('login');
    }
}
