<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Video
{
    public static function all(int $limit = 0): array
    {
        $pdo = Database::conn();
        $sql = 'SELECT * FROM videos ORDER BY id DESC';
        if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit; }
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO videos (title, platform, url) VALUES (?,?,?)');
        $stmt->execute([$data['title'],$data['platform'],$data['url']]);
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('UPDATE videos SET title=?, platform=?, url=? WHERE id=?');
        $stmt->execute([$data['title'],$data['platform'],$data['url'],$id]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM videos WHERE id=?');
        $stmt->execute([$id]);
    }
}
