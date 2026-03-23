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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['user_name'] ?? '';
    $tool_id = isset($_POST['tool_id']) ? (int)$_POST['tool_id'] : 0;
    $tool_name = $_POST['tool_name'] ?? '';
    $borrow_date = $_POST['borrow_date'] ?? '';
    $expected_return_date = $_POST['expected_return_date'] ?? '';

    if (empty($user_name) || empty($tool_name) || $tool_id <= 0 || empty($borrow_date) || empty($expected_return_date)) {
        die("Please fill in all fields.");
    }

    $conn->begin_transaction();

    try {
        $checkStmt = $conn->prepare("SELECT available_quantity FROM tools WHERE id = ? FOR UPDATE");
        $checkStmt->bind_param("i", $tool_id);
        $checkStmt->execute();
        $toolResult = $checkStmt->get_result();
        $toolRow = $toolResult->fetch_assoc();
        $checkStmt->close();

        if (!$toolRow) {
            throw new Exception("Tool not found.");
        }

        if ((int)$toolRow['available_quantity'] <= 0) {
            throw new Exception("This tool is not available at the moment.");
        }

        $insertStmt = $conn->prepare("INSERT INTO borrow_records (user_name, tool_id, tool_name, borrow_date, expected_return_date, status) VALUES (?, ?, ?, ?, ?, 'Borrowed')");
        $insertStmt->bind_param("sisss", $user_name, $tool_id, $tool_name, $borrow_date, $expected_return_date);

        if (!$insertStmt->execute()) {
            throw new Exception("Failed to save borrow record.");
        }
        $insertStmt->close();

        $updateStmt = $conn->prepare("UPDATE tools SET available_quantity = available_quantity - 1 WHERE id = ?");
        $updateStmt->bind_param("i", $tool_id);

        if (!$updateStmt->execute()) {
            throw new Exception("Failed to update tool quantity.");
        }
        $updateStmt->close();

        $conn->commit();

        header("Location: user_records.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die($e->getMessage());
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Borrow Tool</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="navbar">

    <div class="container">

        <div class="logo">
            TLMS
        </div>

        <nav class="menu">
            <ul>

                <li><a href="tools.php">Tools</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="borrow.php">Borrow</a></li>
                <li><a href="return.php">Return</a></li>
                

            </ul>
        </nav>

        <div class="nav-buttons">
            <a href="login.php" class="login-btn">Login</a>

        </div>

    </div>

</header>

<section class="borrow-section">

<h2>Borrow a Tool</h2>

<form class="borrow-form" action="borrow.php" method="POST">
  <label for="username">input tool number/id </label>  
<input type="text" id="toolid" name="tool_id" placeholder="tool id/number" required>

<label for="username">User Name</label>
<input type="text" id="username" name="user_name" placeholder="your name" required>

<label for="tool">Select Tool</label>
<input type="text" id="tool" name="tool_name" placeholder="tool name" required>

<label for="borrow-date">Borrow Date</label>
<input type="date" id="borrow-date" name="borrow_date">

<label for="return-date">Return Date</label>
<input type="date" id="return-date" name="expected_return_date">

<button type="submit" class="borrow-submit" >Borrow Tool</button>

</form>

</section>

</body>
</html