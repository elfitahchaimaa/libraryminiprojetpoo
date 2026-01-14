<?php

require_once 'Member.php';

class StudentMember extends Member {
    public function getMaxBooks(): int { return 3; }
    public function getLoanDays(): int { return 14; }
}
?>