<?php
require_once 'auth_check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TLMS</title>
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
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .welcome {
            font-size: 22px;
            color: #444;
        }
        .topbar a {
            text-decoration: none;
            color: #555;
            font-weight: bold;
            margin-left: 15px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .card {
            background: white;
            padding: 30px 20px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            text-align: center;
        }
        .card h3 {
            margin-bottom: 10px;
            color: #444;
        }
        .card p {
            color: #777;
            margin-bottom: 18px;
        }
        .card a {
            display: inline-block;
            padding: 10px 18px;
            background: #e59b8c;
            color: white;
            text-decoration: none;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="topbar">
        <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
        <div>
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <h3>View Tools</h3>
            <p>See all tools available in the system.</p>
            <a href="tools.php">Open Tools</a>
        </div>

        <div class="card">
            <h3>Borrow Tool</h3>
            <p>Select a tool and borrow it.</p>
            <a href="borrow.php">Borrow Now</a>
        </div>

        <div class="card">
            <h3>Return Tool</h3>
            <p>Return a borrowed tool.</p>
            <a href="return.php">Return Tool</a>
        </div>

        <div class="card">
            <h3>User Records</h3>
            <p>Check borrowing and return history.</p>
            <a href="user_records.php">View Records</a>
        </div>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="card">
                <h3>User Management</h3>
                <p>Register and manage system users.</p>
                <a href="register.php">Manage Users</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>