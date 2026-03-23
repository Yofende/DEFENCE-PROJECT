<?php
session_start();

$message = "";

// Change this to your own admin password
$admin_password = "admin123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_password = trim($_POST['password']);

    if ($entered_password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: register.php");
        exit();
    } else {
        $message = "Incorrect admin password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin_login.css">
</head>
<body>

<div class="login-container">
    <h2>Admin Access</h2>
    <p>Please enter the admin password to continue to user management.</p>

    <?php if (!empty($message)): ?>
        <div class="message error"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="password">Admin Password</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>