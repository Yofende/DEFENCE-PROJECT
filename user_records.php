<?php
require_once 'auth_check.php';
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tlms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, user_name, tool_name, borrow_date, expected_return_date, actual_return_date, status, created_at
        FROM borrow_records
        ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Records - TLMS</title>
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
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        .top-links {
            margin-bottom: 20px;
        }

        .top-links a {
            text-decoration: none;
            margin-right: 15px;
            color: #555;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table th, table td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #f2f2f2;
        }

        .status-borrowed {
            color: #d97706;
            font-weight: bold;
        }

        .status-returned {
            color: #16a34a;
            font-weight: bold;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #f4a896;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="borrow_form.php">Borrow Tool</a>
        <a href="return.php">Return Tool</a>
    </div>

    <h1>User Records</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Tool Name</th>
                <th>Borrow Date</th>
                <th>Expected Return Date</th>
                <th>Actual Return Date</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['tool_name']); ?></td>
                    <td><?php echo $row['borrow_date']; ?></td>
                    <td><?php echo $row['expected_return_date']; ?></td>
                    <td><?php echo $row['actual_return_date'] ? $row['actual_return_date'] : '-'; ?></td>
                    <td>
                        <?php if ($row['status'] == 'Borrowed'): ?>
                            <span class="status-borrowed"><?php echo $row['status']; ?></span>
                        <?php else: ?>
                            <span class="status-returned"><?php echo $row['status']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="empty">No records found yet.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>

<?php
$conn->close();
?>