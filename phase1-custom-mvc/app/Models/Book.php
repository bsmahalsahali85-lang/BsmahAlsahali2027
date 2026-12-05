<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Book extends Model
{
    protected string $table = 'books';

    public function create(array $data): int
    {
        $sql = 'INSERT INTO books (title, author, isbn, published_year, copies_available, description)
                VALUES (:title, :author, :isbn, :published_year, :copies_available, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'title'            => $data['title'],
            'author'           => $data['author'],
            'isbn'             => $data['isbn'],
            'published_year'   => (int) $data['published_year'],
            'copies_available' => (int) $data['copies_available'],
            'description'      => $data['description'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE books
                SET title = :title,
                    author = :author,
                    isbn = :isbn,
                    published_year = :published_year,
                    copies_available = :copies_available,
                    description = :description
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'               => $id,
            'title'            => $data['title'],
            'author'           => $data['author'],
            'isbn'             => $data['isbn'],
            'published_year'   => (int) $data['published_year'],
            'copies_available' => (int) $data['copies_available'],
            'description'      => $data['description'],
        ]);
    }

    public function isbnExists(string $isbn, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM books WHERE isbn = :isbn AND id != :id LIMIT 1');
            $stmt->execute(['isbn' => $isbn, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM books WHERE isbn = :isbn LIMIT 1');
            $stmt->execute(['isbn' => $isbn]);
        }
        return (bool) $stmt->fetch();
    }

    public function search(string $query): array
    {
        // PDO (emulate prepares off) requires a unique placeholder per use.
        $like = '%' . $query . '%';
        $stmt = $this->db->prepare(
            'SELECT * FROM books
             WHERE title LIKE :title_q OR author LIKE :author_q OR isbn LIKE :isbn_q
             ORDER BY id DESC'
        );
        $stmt->execute([
            'title_q'  => $like,
            'author_q' => $like,
            'isbn_q'   => $like,
        ]);
        return $stmt->fetchAll();
    }
}
