<?php
require_once '../includes/auth.php';
require_once '../config/Database.php';
require_once '../classes/Book.php';

$db = new Database();
$conn = $db->connect();

$book = new Book($conn);
$data = $book->getSingle($_GET['id']);

if ($_POST) {
    $book->update($_GET['id'], $_POST['name'], $_POST['author'], $_POST['genre'], $_POST['publish_date']);
    header("Location: dashboard.php");
}

include '../includes/header.php';
?>

<h2>Edit Book</h2>

<form method="POST">
    <input name="name" value="<?php echo $data['name']; ?>"><br><br>
    <input name="author" value="<?php echo $data['author']; ?>"><br><br>
    <input name="genre" value="<?php echo $data['genre']; ?>"><br><br>
    <input type="date" name="publish_date" value="<?php echo $data['publish_date']; ?>"><br><br>
    <button>Update</button>
</form>

<?php include '../includes/footer.php'; ?>