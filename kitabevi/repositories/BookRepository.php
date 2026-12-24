<?php
class BookRepository
{
    private $db;
    private $lang;

    private const SELECT = 'SELECT b.*, t.title, t.description
                            FROM books b
                            JOIN book_translations t ON t.book_id = b.id AND t.lang = ?';

    public function __construct(mysqli $db, string $lang)
    {
        $this->db   = $db;
        $this->lang = $lang;
    }

    public function all(): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' ORDER BY b.id');
        $stmt->bind_param('s', $this->lang);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function byCategory(string $category): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.category = ? ORDER BY b.id');
        $stmt->bind_param('ss', $this->lang, $category);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.id = ?');
        $stmt->bind_param('si', $this->lang, $id);
        $stmt->execute();

        $book = $stmt->get_result()->fetch_assoc();
        return $book ?: null;
    }

    public function discounted(int $limit): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE b.old_price IS NOT NULL ORDER BY (b.old_price - b.price) DESC LIMIT ?');
        $stmt->bind_param('si', $this->lang, $limit);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countByCategory(): array
    {
        $result = $this->db->query('SELECT category, COUNT(*) AS total FROM books GROUP BY category');
        $counts = [];
        foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
            $counts[$row['category']] = (int) $row['total'];
        }
        return $counts;
    }
}
