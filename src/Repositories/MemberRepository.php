<?php


require_once __DIR__ . '/../Models/Member.php';
require_once __DIR__ . '/../Models/StudentMember.php';
require_once __DIR__ . '/../Models/FacultyMember.php';
require_once __DIR__ . '/DatabaseConnection.php';

class MemberRepository {
    public function findById(int $id): ?Member {
        $pdo = DatabaseConnection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM members WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        if ($data['type'] === 'student') {
            return new StudentMember($data['id'], $data['name'], $data['email'], $data['expiry_date']);
        }

        return new FacultyMember($data['id'], $data['name'], $data['email'], $data['expiry_date']);
    }
}
?>