<?php
session_start();

require_once '../config/Database.php';
require_once '../classes/User.php';

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $loggedInUser = $user->login($email, $password);

    if ($loggedInUser) {
        $_SESSION['user_id'] = $loggedInUser['id'];
        $_SESSION['user_name'] = $loggedInUser['name'];

        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid Credentials!";
    }
}
?>

<?php include '../includes/header.php'; ?>

<h2>Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<p><?php echo $message; ?></p>

<a href="register.php">Create Account</a>

<?php include '../includes/footer.php'; ?>