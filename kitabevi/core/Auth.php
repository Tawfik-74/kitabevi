<?php
class Auth
{
    private $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    public function attempt(string $username, string $password): bool
    {
        $user = $this->users->findByUsername($username);

        if ($user === null || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        return true;
    }

    public function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin(): bool
    {
        return $this->check() && ($_SESSION['role'] ?? '') === 'admin';
    }

    public function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function name(): string
    {
        return $_SESSION['full_name'] ?? '';
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['full_name'], $_SESSION['role']);
        session_regenerate_id(true);
    }
}
