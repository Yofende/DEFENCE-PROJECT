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

$sql = "SELECT * FROM tools ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tools Gallery - TLMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #e59b8c;
        }

        .nav-links a {
            margin: 0 12px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
        }

        .login-btn {
            padding: 10px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            text-decoration: none;
            color: #555;
            font-weight: bold;
        }

        .container {
            width: 92%;
            margin: 30px auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #444;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .tool-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            text-align: center;
            padding-bottom: 20px;
        }

        .tool-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #eee;
        }

        .tool-card h3 {
            margin: 16px 0 8px;
            color: #444;
        }

        .tool-card p {
            margin: 6px 0;
            color: #777;
        }

        .status-available {
            color: #22c55e;
            font-weight: bold;
        }

        .status-unavailable {
            color: #ef4444;
            font-weight: bold;
        }

        .qty {
            color: #555;
            font-weight: bold;
        }

        .borrow-btn, .disabled-btn {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 18px;
            border-radius: 20px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
        }

        .borrow-btn {
            background: #4ade80;
        }

        .disabled-btn {
            background: #9ca3af;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">TLMS</div>

    <div class="nav-links">
        <a href="tools.php">Tools</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="borrow_form.php">Borrow</a>
        <a href="return.php">Return</a>
    </div>

    <a href="index.php" class="login-btn"> back to home</a>
</div>

<div class="container">
    <h1>Available Tools</h1>

    <div class="tools-grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="tool-card">
                    <img src="<?php echo !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'images/default.jpg'; ?>" alt="<?php echo htmlspecialchars($row['tool_name']); ?>">

                    <h3><?php echo htmlspecialchars($row['tool_name']); ?></h3>
                    <p>Category: <?php echo htmlspecialchars($row['category']); ?></p>
                    <p class="qty">Available: <?php echo $row['available_quantity']; ?> / <?php echo $row['total_quantity']; ?></p>

                    <?php if ($row['available_quantity'] > 0): ?>
                        <p class="status-available">Status: Available</p>
                        <a class="borrow-btn" href="borrow_form.php?tool_id=<?php echo $row['id']; ?>">Borrow</a>
                    <?php else: ?>
                        <p class="status-unavailable">Status: Not Available</p>
                        <button class="disabled-btn" disabled>Not Available</button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No tools found in the system.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>