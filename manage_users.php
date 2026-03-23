<?php
session_start();

/*
-----------------------------------------
DATABASE CONNECTION
-----------------------------------------
*/
$host = "localhost";
$dbname = "tlms";
$db_username = "root";
$db_password = "";

$conn = new mysqli($host, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/*
-----------------------------------------
ADMIN ACCESS CONTROL
-----------------------------------------
Assumes login stores:
$_SESSION['role'] = 'admin';
*/
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Only the admin can manage users.");
}

/*
-----------------------------------------
FETCH ALL USERS
-----------------------------------------
*/
$sql = "SELECT id, full_name, username, role, created_at FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="manage_users.css">
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>User Management</h2>
        <a href="register.php" class="add-btn">+ Add New User</a>
    </div>

    <p class="subtitle">
        welcome admin! You are eligible to view, add, edit, and delete users directly from the website.
    </p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
<th>Full Name</th>
<th>Username</th>
<th>Role</th>
<th>Created At</th>
<th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($user = $result->fetch_assoc()): ?>
                        <tr>
                           <td><?php echo htmlspecialchars($user['id']); ?></td>
<td><?php echo htmlspecialchars($user['full_name']); ?></td>
<td><?php echo htmlspecialchars($user['username']); ?></td>
<td><?php echo htmlspecialchars($user['role']); ?></td>
<td><?php echo htmlspecialchars($user['created_at']); ?></td>
<td class="actions">
    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="edit-btn">Edit</a>
    <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
</td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-data">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>