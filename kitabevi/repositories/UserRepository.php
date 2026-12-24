<?php
class UserRepository
{
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, full_name, email, role, created_at FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        return $user ?: null;
    }

    public function usernameExists(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    public function create(string $username, string $password, string $fullName, string $email): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare('INSERT INTO users (username, password, full_name, email) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $username, $hash, $fullName, $email);
        $stmt->execute();
    }

    public function all(): array
    {
        $result = $this->db->query('SELECT id, username, full_name, email, role, created_at FROM users ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetch_row()[0];
    }

    public function deleteMember(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }
}
