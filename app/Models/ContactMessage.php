<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class ContactMessage
{
    public static function all(): array
    {
        $pdo = Database::conn();
        return $pdo->query('SELECT * FROM contact_messages ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function count(): int
    {
        $pdo = Database::conn();
        return (int)$pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    }

    public static function create(array $data): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, message) VALUES (?,?,?,?)');
        $stmt->execute([$data['name'],$data['email'],$data['phone'],$data['message']]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::conn();
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id=?');
        $stmt->execute([$id]);
    }
}
