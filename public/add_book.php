<?php
require_once '../includes/auth.php';
require_once '../config/Database.php';
require_once '../classes/Book.php';

$db = new Database();
$conn = $db->connect();

$book = new Book($conn);

if ($_POST) {
    $book->add($_SESSION['user_id'], $_POST['name'], $_POST['author'], $_POST['genre'], $_POST['publish_date']);
    header("Location: dashboard.php");
}

include '../includes/header.php';
?>

<h2>Add Book</h2>

<form method="POST">
    <input name="name" placeholder="Name" required><br><br>
    <input name="author" placeholder="Author" required><br><br>
    <input name="genre" placeholder="Genre"><br><br>
    <input type="date" name="publish_date"><br><br>
    <button>Add</button>
</form>

<?php include '../includes/footer.php'; ?>