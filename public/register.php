<?php
session_start();

require_once '../config/Database.php';
require_once '../classes/User.php';

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($user->register($name, $email, $password)) {
        $message = "User Registered Successfully!";
    } else {
        $message = "Registration Failed!";
    }
}
?>

<?php include '../includes/header.php'; ?>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>

<p><?php echo $message; ?></p>

<a href="login.php">Already have an account? Login</a>

<?php include '../includes/footer.php'; ?>