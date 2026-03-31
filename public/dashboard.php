<?php
require_once '../includes/auth.php';
require_once '../config/Database.php';
require_once '../classes/Book.php';

$db = new Database();
$conn = $db->connect();

$book = new Book($conn);
$books = $book->getByUser($_SESSION['user_id']);

include '../includes/header.php';
?>

<h2>Welcome <?php echo $_SESSION['user_name']; ?></h2>

<a href="add_book.php">Add Book</a> |
<a href="logout.php">Logout</a>

<h3>Your Books</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Author</th>
    <th>Genre</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($row = $books->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['author']; ?></td>
    <td><?php echo $row['genre']; ?></td>
    <td><?php echo $row['publish_date']; ?></td>
    <td>
        <a href="edit_book.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_book.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>