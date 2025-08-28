<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.html");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "school_db"; // Tapaiko DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch counts
// Students
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalStudents = $result->fetch_assoc()['total'];

// Teachers
$result = $conn->query("SELECT COUNT(*) AS total FROM teachers");
$totalTeachers = $result->fetch_assoc()['total'];

// Staff
$result = $conn->query("SELECT COUNT(*) AS total FROM staff");
$totalStaff = $result->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Dashboard</title>
    <style>
        body {margin:0; font-family: Arial, sans-serif; background:#f4f6f9;}
        .sidebar {
            position: fixed; left:0; top:0; width:220px; height:100%;
            background:#2c3e50; color:#fff; padding:20px 0;
        }
        .sidebar h2 { text-align:center; margin-bottom:30px;}
        .sidebar a { display:block; color:#fff; padding:12px 20px; text-decoration:none; }
        .sidebar a:hover { background:#34495e; }
        .main-content { margin-left:220px; padding:20px; }
        .card {
            background:#fff; padding:20px; margin:15px 0;
            border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);
        }
        button {padding:10px 15px; border:none; border-radius:5px; cursor:pointer;}
        .btn-green {background:#2ecc71; color:#fff;}
        .btn-green:hover {background:#27ae60;}
        .logout-btn {background:#e74c3c; color:#fff;}
        .logout-btn:hover {background:#c0392b;}
    </style>
</head>
<body>
<div class="sidebar">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="logo.jpg" alt="School Logo" style="width:100px; height:100px; border-radius:50%; object-fit:cover; box-shadow:0 4px 8px rgba(0,0,0,0.2);">
    </div>
    <h2>School Dashboard</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="student_entry.php">➕ Add Student</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main-content">
    <h1>Welcome, <?php echo $_SESSION["user"]; ?> 🎉</h1>
    <p>Here is the summary of your school data:</p>

    <div class="card">
        <h2>👩‍🎓 Total Students</h2>
        <p><?php echo $totalStudents; ?></p>
    </div>

    <div class="card">
        <h2>🧑‍🏫 Total Teachers</h2>
        <p><?php echo $totalTeachers; ?></p>
    </div>

    <div class="card">
        <h2>👨‍💼 Total Staff</h2>
        <p><?php echo $totalStaff; ?></p>
    </div>

    <div class="card">
        <h2>➕ Add New Student</h2>
        <a href="student_entry.php"><button class="btn-green">Go to Student Entry</button></a>
    </div>

    <form action="logout.php" method="POST">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>
</body>
</html>
