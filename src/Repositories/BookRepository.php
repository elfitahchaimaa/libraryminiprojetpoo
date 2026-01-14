<?php
require_once __DIR__ . '/../Models/Book.php';
require_once __DIR__ . '/DatabaseConnection.php';

class BookRepository {
    public function findById(int $id): ?Book {
        $pdo = DatabaseConnection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new Book($data['id'], $data['isbn'], $data['title'], $data['category'], $data['copies']);
    }

    public function decreaseCopies(int $id) {
        $pdo = DatabaseConnection::getConnection();
        $pdo->prepare("UPDATE books SET copies = copies - 1 WHERE id=?")->execute([$id]);
    }
}
?>