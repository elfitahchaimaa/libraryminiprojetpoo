<?php

require_once 'Member.php';

class FacultyMember extends Member {
    public function getMaxBooks(): int { return 10; }
    public function getLoanDays(): int { return 30; }
}
?>