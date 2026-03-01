<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Application
{
    public static function all(): array
    {
        $pdo = Database::conn();
        return $pdo->query('SELECT * FROM applications ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function count(): int
    {
        $pdo = Database::conn();
        return (int)$pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO applications (name, email, phone, program, college) VALUES (?,?,?,?,?)');
        $stmt->execute([$data['name'],$data['email'],$data['phone'],$data['program'],$data['college']]);
    }
}
