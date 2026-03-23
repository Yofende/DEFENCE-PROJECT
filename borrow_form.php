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

$tool_id = isset($_GET['tool_id']) ? (int)$_GET['tool_id'] : 0;
$tool = null;

if ($tool_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM tools WHERE id = ?");
    $stmt->bind_param("i", $tool_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tool = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();

if (!$tool) {
    die("Tool not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Tool - TLMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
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

        input {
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
            background:#e49a84 ;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .readonly-box {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Borrow a Tool</h2>

    <form action="borrow.php" method="POST">
        <input type="hidden" name="tool_id" value="<?php echo $tool['id']; ?>">
        <input type="hidden" name="tool_name" value="<?php echo htmlspecialchars($tool['tool_name']); ?>">

        <label>User Name</label>
        <input type="text" name="user_name" required>

        <label>Selected Tool</label>
        <div class="readonly-box"><?php echo htmlspecialchars($tool['tool_name']); ?></div>

        <label>Borrow Date</label>
        <input type="date" name="borrow_date" required>

        <label>Expected Return Date</label>
        <input type="date" name="expected_return_date" required>

        <button type="submit">Borrow Tool</button>
    </form>
</div>

</body>
</html>