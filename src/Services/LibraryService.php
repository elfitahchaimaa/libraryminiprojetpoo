<?php

require_once __DIR__ . '/../Repositories/MemberRepository.php';
require_once __DIR__ . '/../Repositories/BookRepository.php';
require_once __DIR__ . '/../Repositories/DatabaseConnection.php';

class LibraryService {
    private MemberRepository $memberRepo;
    private BookRepository $bookRepo;

    public function __construct() {
        $this->memberRepo = new MemberRepository();
        $this->bookRepo = new BookRepository();
    }

    public function borrowBook(int $memberId, int $bookId) {
        $member = $this->memberRepo->findById($memberId);
        $book = $this->bookRepo->findById($bookId);

        if (!$member || !$book) {
            echo "Membre ou livre introuvable\n";
            return;
        }

        if ($member->isExpired()) {
            echo "Adhésion expirée\n";
            return;
        }

        if ($book->copies <= 0) {
            echo "Livre non disponible\n";
            return;
        }

        $borrowDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime("+".$member->getLoanDays()." days"));

        $pdo = DatabaseConnection::getConnection();
        $stmt = $pdo->prepare("INSERT INTO borrow_records VALUES (NULL,?,?,?, ?,NULL)");
        $stmt->execute([$memberId, $bookId, $borrowDate, $dueDate]);

        $this->bookRepo->decreaseCopies($bookId);

        echo "Livre emprunté avec succès. Retour avant: $dueDate\n";
    }
}
?>