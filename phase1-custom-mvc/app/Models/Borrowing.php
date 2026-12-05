<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Borrowing extends Model
{
    protected string $table = 'borrowings';

    public function forBook(int $bookId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM borrowings WHERE book_id = :book_id ORDER BY borrowed_at DESC'
        );
        $stmt->execute(['book_id' => $bookId]);
        return $stmt->fetchAll();
    }
}
