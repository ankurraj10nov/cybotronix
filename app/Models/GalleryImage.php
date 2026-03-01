<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class GalleryImage
{
    public static function all(): array
    {
        $pdo = Database::conn();
        return $pdo->query('SELECT * FROM gallery_images ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function latest(int $limit): array
    {
        $pdo = Database::conn();
        $stmt = $pdo->query('SELECT * FROM gallery_images ORDER BY id DESC LIMIT ' . (int)$limit);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('SELECT * FROM gallery_images WHERE id=? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO gallery_images (path, category) VALUES (?,?)');
        $stmt->execute([$data['path'],$data['category']]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM gallery_images WHERE id=?');
        $stmt->execute([$id]);
    }
}
