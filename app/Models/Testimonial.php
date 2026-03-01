<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Testimonial
{
    public static function all(int $limit = 0): array
    {
        $pdo = Database::conn();
        $sql = 'SELECT * FROM testimonials ORDER BY id DESC';
        if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit; }
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO testimonials (author, role, content) VALUES (?,?,?)');
        $stmt->execute([$data['author'],$data['role'],$data['content']]);
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('UPDATE testimonials SET author=?, role=?, content=? WHERE id=?');
        $stmt->execute([$data['author'],$data['role'],$data['content'],$id]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id=?');
        $stmt->execute([$id]);
    }
}
