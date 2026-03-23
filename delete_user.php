<?php
require_once 'admin_check.php';

$host = "localhost";
$dbname = "tlms";
$db_username = "root";
$db_password = "";

$conn = new mysqli($host, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("User ID is missing.");
}

$user_id = (int) $_GET['id'];

// Prevent admin from deleting their own account while logged in
if (isset($_SESSION['user_id']) && $user_id === (int)$_SESSION['user_id']) {
    die("You cannot delete the account you are currently logged in with.");
}

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    header("Location: manage_users.php");
    exit();
} else {
    echo "Failed to delete user.";
}

$stmt->close();
$conn->close();
?>