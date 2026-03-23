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
$message = "";
$error = "";

// Fetch user data
$stmt = $conn->prepare("SELECT id, full_name, username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Update user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? 'user');

    if (empty($full_name) || empty($username) || empty($role)) {
        $error = "Please fill in all required fields.";
    } else {
        // Check if another user already uses the same username
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $checkStmt->bind_param("si", $username, $user_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "That username is already taken.";
        } else {
            if (!empty($password)) {
                $updateStmt = $conn->prepare("UPDATE users SET full_name = ?, username = ?, password = ?, role = ? WHERE id = ?");
                $updateStmt->bind_param("ssssi", $full_name, $username, $password, $role, $user_id);
            } else {
                $updateStmt = $conn->prepare("UPDATE users SET full_name = ?, username = ?, role = ? WHERE id = ?");
                $updateStmt->bind_param("sssi", $full_name, $username, $role, $user_id);
            }

            if ($updateStmt->execute()) {
                $message = "User updated successfully.";

                // Refresh displayed data
                $stmt = $conn->prepare("SELECT id, full_name, username, role FROM users WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();
            } else {
                $error = "Failed to update user.";
            }

            $updateStmt->close();
        }

        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - TLMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 20px;
            color: #444;
        }

        label {
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 18px;
            padding: 12px;
            border: none;
            border-radius: 22px;
            background: #e59b8c;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            color: green;
            margin-bottom: 12px;
        }

        .error {
            color: red;
            margin-bottom: 12px;
        }

        .links {
            margin-bottom: 20px;
        }

        .links a {
            text-decoration: none;
            margin-right: 15px;
            color: #555;
            font-weight: bold;
        }

        .note {
            font-size: 14px;
            color: #777;
            margin-top: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="links">
        <a href="manage_users.php">Manage Users</a>
        <a href="register.php">Register User</a>
        <a href="logout.php">Logout</a>
    </div>

    <h2>Edit User</h2>

    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="edit_user.php?id=<?php echo $user['id']; ?>" method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label>New Password</label>
        <input type="text" name="password" placeholder="Leave empty to keep current password">
        <p class="note">Leave this empty if you do not want to change the password.</p>

        <label>Role</label>
        <select name="role">
            <option value="user" <?php echo ($user['role'] === 'user') ? 'selected' : ''; ?>>User</option>
            <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
        </select>

        <button type="submit">Update User</button>
    </form>
</div>

</body>
</html>

<?php
$conn->close();
?>