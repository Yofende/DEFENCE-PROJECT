<?php
require_once 'admin_check.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tlms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name'] ?? '');
    $username_input = trim($_POST['username'] ?? '');
    $password_input = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? 'user');

    if (!empty($full_name) && !empty($username_input) && !empty($password_input)) {
        $stmt = $conn->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $username_input, $password_input, $role);

      if ($stmt->execute()) {
    header("Location: manage_users.php");
    exit();
} else {
    $error = "Error: username may already exist.";
}
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}

$result = $conn->query("SELECT id, full_name, username, role, created_at FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - TLMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }
        h2 {
            color: #444;
            margin-bottom: 20px;
        }
        form {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            align-items: end;
            margin-bottom: 30px;
        }
        input, select, button {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            background: #e59b8c;
            color: white;
            font-weight: bold;
            border: none;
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border-bottom: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background: #f2f2f2;
        }
        .top-links a {
            text-decoration: none;
            margin-right: 15px;
            color: #555;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-links">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
        <a href="manage_users.php">manage Users</a>
    </div>

    <h2>User Management</h2>

    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="text" name="password" placeholder="Password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Register User</button>
    </form>

    <h2>Registered Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Role</th>
            <th>Created At</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No users found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>

<?php
$conn->close();
?>