<?php
/**
 * Book Model
 * Handles all database interactions for the books table.
 */

require_once __DIR__ . '/../config/database.php';

class Book
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ─── Read ─────────────────────────────────────────────────────────────────

    /**
     * Return all books, newest first.
     *
     * @return array<int, array>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, title, author, price, image, description, created_at
               FROM books
           ORDER BY created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Return paginated books, optionally filtered by a search term.
     *
     * @return array{books: array, total: int, pages: int}
     */
    public function getPaginated(int $page = 1, int $perPage = BOOKS_PER_PAGE, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $like   = '%' . $search . '%';

        $countSql = 'SELECT COUNT(*) FROM books WHERE title LIKE :s OR author LIKE :s2';
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute([':s' => $like, ':s2' => $like]);
        $total = (int)$countStmt->fetchColumn();

        $sql = 'SELECT id, title, author, price, image, description, created_at
                  FROM books
                 WHERE title LIKE :s OR author LIKE :s2
              ORDER BY created_at DESC
                 LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':s',      $like,    PDO::PARAM_STR);
        $stmt->bindValue(':s2',     $like,    PDO::PARAM_STR);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return [
            'books' => $stmt->fetchAll(),
            'total' => $total,
            'pages' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * Find a single book by its primary key. Returns null if not found.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, title, author, price, image, description, created_at FROM books WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Search books by title or author (simple keyword match).
     *
     * @return array<int, array>
     */
    public function search(string $term): array
    {
        $like = '%' . $term . '%';
        $stmt = $this->db->prepare(
            'SELECT id, title, author, price, image, description
               FROM books
              WHERE title LIKE :t OR author LIKE :a
           ORDER BY title ASC'
        );
        $stmt->execute([':t' => $like, ':a' => $like]);
        return $stmt->fetchAll();
    }

    // ─── Write ────────────────────────────────────────────────────────────────

    /**
     * Insert a new book. Returns the new book's ID.
     */
    public function create(string $title, string $author, float $price, ?string $image, string $description = ''): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO books (title, author, price, image, description, created_at)
             VALUES (:title, :author, :price, :image, :description, NOW())'
        );
        $stmt->execute([
            ':title'       => $title,
            ':author'      => $author,
            ':price'       => $price,
            ':image'       => $image,
            ':description' => $description,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Update an existing book. Returns true on success.
     */
    public function update(int $id, string $title, string $author, float $price, ?string $image, string $description = ''): bool
    {
        // Only update image column when a new file was uploaded.
        if ($image !== null) {
            $sql = 'UPDATE books SET title=:title, author=:author, price=:price, image=:image, description=:description WHERE id=:id';
            $params = [':title' => $title, ':author' => $author, ':price' => $price, ':image' => $image, ':description' => $description, ':id' => $id];
        } else {
            $sql = 'UPDATE books SET title=:title, author=:author, price=:price, description=:description WHERE id=:id';
            $params = [':title' => $title, ':author' => $author, ':price' => $price, ':description' => $description, ':id' => $id];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    /**
     * Delete a book by ID. Returns the image filename (so the caller can remove the file).
     */
    public function delete(int $id): ?string
    {
        // Grab image path before deleting so we can clean up the file.
        $book = $this->findById($id);
        if (!$book) {
            return null;
        }

        $stmt = $this->db->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $book['image'];
    }

    /**
     * Return total number of books in the catalog.
     */
    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }
}