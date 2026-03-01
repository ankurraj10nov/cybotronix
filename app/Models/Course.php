<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Course
{
    private static function hasThumbnailColumn(): bool
    {
        $pdo = Database::conn();
        $stmt = $pdo->query("SHOW COLUMNS FROM courses LIKE 'thumbnail'");
        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function ensureThumbnailColumn(): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->query("SHOW COLUMNS FROM courses LIKE 'thumbnail'");
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            $pdo->exec("ALTER TABLE courses ADD COLUMN thumbnail VARCHAR(255) DEFAULT '' AFTER outcomes");
        }
    }

    public static function all(int $limit = 0): array
    {
        $pdo = Database::conn();
        $sql = 'SELECT * FROM courses ORDER BY id DESC';
        if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit; }
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function count(): int
    {
        $pdo = Database::conn();
        return (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        if (self::hasThumbnailColumn()) {
            $stmt = $pdo->prepare('INSERT INTO courses (title, description, duration, tools, outcomes, thumbnail) VALUES (?,?,?,?,?,?)');
            $thumb = $data['thumbnail'] ?? '';
            $stmt->execute([$data['title'],$data['description'],$data['duration'],$data['tools'],$data['outcomes'],$thumb]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO courses (title, description, duration, tools, outcomes) VALUES (?,?,?,?,?)');
            $stmt->execute([$data['title'],$data['description'],$data['duration'],$data['tools'],$data['outcomes']]);
        }
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::conn();
        if (self::hasThumbnailColumn()) {
            $stmt = $pdo->prepare('UPDATE courses SET title=?, description=?, duration=?, tools=?, outcomes=?, thumbnail=? WHERE id=?');
            $thumb = $data['thumbnail'] ?? '';
            $stmt->execute([$data['title'],$data['description'],$data['duration'],$data['tools'],$data['outcomes'],$thumb,$id]);
        } else {
            $stmt = $pdo->prepare('UPDATE courses SET title=?, description=?, duration=?, tools=?, outcomes=? WHERE id=?');
            $stmt->execute([$data['title'],$data['description'],$data['duration'],$data['tools'],$data['outcomes'],$id]);
        }
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id=?');
        $stmt->execute([$id]);
    }
}
