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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['record_id'])) {
    $record_id = (int) $_POST['record_id'];

    $conn->begin_transaction();

    try {
        $findStmt = $conn->prepare("SELECT tool_id FROM borrow_records WHERE id = ? AND status = 'Borrowed' FOR UPDATE");
        $findStmt->bind_param("i", $record_id);
        $findStmt->execute();
        $recordResult = $findStmt->get_result();
        $record = $recordResult->fetch_assoc();
        $findStmt->close();

        if (!$record) {
            throw new Exception("Borrow record not found or already returned.");
        }

        $tool_id = (int)$record['tool_id'];

        $updateRecordStmt = $conn->prepare("UPDATE borrow_records SET status = 'Returned', actual_return_date = CURDATE() WHERE id = ?");
        $updateRecordStmt->bind_param("i", $record_id);

        if (!$updateRecordStmt->execute()) {
            throw new Exception("Failed to update borrow record.");
        }
        $updateRecordStmt->close();

        $updateToolStmt = $conn->prepare("UPDATE tools SET available_quantity = available_quantity + 1 WHERE id = ?");
        $updateToolStmt->bind_param("i", $tool_id);

        if (!$updateToolStmt->execute()) {
            throw new Exception("Failed to update tool quantity.");
        }
        $updateToolStmt->close();

        $conn->commit();

        header("Location: return.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die($e->getMessage());
    }
}

$sql = "SELECT id, user_name, tool_name, borrow_date, expected_return_date, status
        FROM borrow_records
        WHERE status = 'Borrowed'
        ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Tool - TLMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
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

        a {
            text-decoration: none;
            color: #555;
            font-weight: bold;
            margin-right: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #f2f2f2;
        }

        .btn-return {
            background: #f4a896;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php">Dashboard</a>
    <a href="user_records.php">User Records</a>
    <a href="tools.php">Tools</a>

    <h1>Return Borrowed Tools</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Tool Name</th>
                <th>Borrow Date</th>
                <th>Expected Return Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['tool_name']); ?></td>
                    <td><?php echo $row['borrow_date']; ?></td>
                    <td><?php echo $row['expected_return_date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <form action="return.php" method="POST">
                            <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-return">Return Tool</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="empty">No borrowed tools found.</p>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$conn->close();
?>