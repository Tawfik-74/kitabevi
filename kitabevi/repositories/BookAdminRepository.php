<?php
class BookAdminRepository
{
    private $db;
    private $languages;

    private const FIELDS = [
        'author', 'category', 'price', 'old_price', 'stock', 'publish_date', 'cover',
        'author_link', 'publisher', 'publisher_address', 'publisher_phone',
    ];

    public function __construct(mysqli $db, array $languages)
    {
        $this->db        = $db;
        $this->languages = $languages;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $book = $stmt->get_result()->fetch_assoc();

        if (!$book) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT lang, title, description FROM book_translations WHERE book_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
            $book['title_' . $row['lang']]       = $row['title'];
            $book['description_' . $row['lang']] = $row['description'];
        }

        return $book;
    }

    public function create(array $data): int
    {
        $this->db->begin_transaction();

        $stmt = $this->db->prepare(
            'INSERT INTO books (author, category, price, old_price, stock, publish_date, cover,
                                author_link, publisher, publisher_address, publisher_phone)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $values = $this->values($data);
        $stmt->bind_param('ssddissssss', ...$values);
        $stmt->execute();
        $id = $this->db->insert_id;

        $this->saveTranslations($id, $data);
        $this->db->commit();

        return $id;
    }

    public function update(int $id, array $data): void
    {
        $this->db->begin_transaction();

        $stmt = $this->db->prepare(
            'UPDATE books SET author = ?, category = ?, price = ?, old_price = ?, stock = ?, publish_date = ?,
                              cover = ?, author_link = ?, publisher = ?, publisher_address = ?, publisher_phone = ?
             WHERE id = ?'
        );
        $values   = $this->values($data);
        $values[] = $id;
        $stmt->bind_param('ssddissssssi', ...$values);
        $stmt->execute();

        $this->saveTranslations($id, $data);
        $this->db->commit();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM books WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM books')->fetch_row()[0];
    }

    private function values(array $data): array
    {
        $values = [];
        foreach (self::FIELDS as $field) {
            $values[] = $data[$field];
        }
        return $values;
    }

    private function saveTranslations(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO book_translations (book_id, lang, title, description) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE title = VALUES(title), description = VALUES(description)'
        );
        foreach ($this->languages as $lang) {
            $title       = $data['title_' . $lang];
            $description = $data['description_' . $lang];
            $stmt->bind_param('isss', $id, $lang, $title, $description);
            $stmt->execute();
        }
    }
}
