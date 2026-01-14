<?php

require_once '../src/Services/LibraryService.php';

$service = new LibraryService();
$service->borrowBook(1, 1);
?>