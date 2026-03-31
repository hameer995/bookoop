<?php
require_once '../includes/auth.php';
require_once '../config/Database.php';
require_once '../classes/Book.php';

$db = new Database();
$conn = $db->connect();

$book = new Book($conn);
$book->delete($_GET['id']);

header("Location: dashboard.php");
