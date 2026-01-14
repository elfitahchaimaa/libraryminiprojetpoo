<?php

abstract class Member {
    protected int $id;
    protected string $name;
    protected string $email;
    protected string $expiryDate;

    public function __construct($id, $name, $email, $expiryDate) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->expiryDate = $expiryDate;
    }

    abstract public function getMaxBooks(): int;
    abstract public function getLoanDays(): int;

    public function isExpired(): bool {
        return date('Y-m-d') > $this->expiryDate;
    }

    public function getId(): int {
        return $this->id;
    }
}
?>