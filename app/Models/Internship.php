<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Internship
{
    public static function all(): array
    {
        $pdo = Database::conn();
        return $pdo->query('SELECT * FROM internships ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function count(): int
    {
        $pdo = Database::conn();
        return (int)$pdo->query('SELECT COUNT(*) FROM internships')->fetchColumn();
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO internships (title, type, duration, eligibility, certification) VALUES (?,?,?,?,?)');
        $stmt->execute([$data['title'],$data['type'],$data['duration'],$data['eligibility'],$data['certification']]);
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('UPDATE internships SET title=?, type=?, duration=?, eligibility=?, certification=? WHERE id=?');
        $stmt->execute([$data['title'],$data['type'],$data['duration'],$data['eligibility'],$data['certification'],$id]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM internships WHERE id=?');
        $stmt->execute([$id]);
    }
}
