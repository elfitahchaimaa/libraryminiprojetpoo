<?php

class Book {
    public function __construct(
        public int $id,
        public string $isbn,
        public string $title,
        public string $category,
        public int $copies
    ) {}
}
?>