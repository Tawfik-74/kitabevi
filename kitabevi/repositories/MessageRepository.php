<?php
class MessageRepository
{
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (name, email, phone, subject, contact_method, newsletter, message)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'sssssis',
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['subject'],
            $data['contact_method'],
            $data['newsletter'],
            $data['message']
        );
        $stmt->execute();
    }

    public function all(): array
    {
        $result = $this->db->query('SELECT * FROM messages ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM messages')->fetch_row()[0];
    }
}
