<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location:admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }
        .sidebar h2 {
            color: #fff;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: #bbb;
            padding: 15px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: #007bff;
        }
        .logout-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ffc107;
            color: #333;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }
        .logout-btn:hover {
            background-color: #e0a800;
        }
        .content {
            margin-left: 250px;
            padding: 40px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
        }
        .card {
            background: #222;
            padding: 20px;
            border-radius: 10px;
            margin: 20px;
            text-align: center;
            color: #fff;
        }
        .card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        .card p {
            font-size: 1.2em;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#">Dashboard</a>
    <a href="#">Manage Users</a>
    <a href="#">Settings</a>
    <a href="#">Reports</a>
    <a href="#">Help</a>
    <a href="admin_logout.php" class="logout-btn">Logout</a>

</div>

<div class="content">
    <div class="header">
        <h1>Welcome, Admin</h1>
        <p>Here’s an overview of your system.</p>
    </div>

    <div class="card">
        <h3>Total Users</h3>
        <p>150</p>
    </div>

    <div class="card">
        <h3>Reports Pending</h3>
        <p>5</p>
    </div>

    <div class="card">
        <h3>System Health</h3>
        <p>All Systems Operational</p>
    </div>
</div>

</body>
</html>
