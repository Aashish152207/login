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
$db   = "login_db";   // ✅ use login_db (not school_db)

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if (isset($_POST['add_student'])) {
    $name     = $_POST['name'];
    $roll_no  = $_POST['roll_no'];
    $class    = $_POST['class'];
    $faculty  = $_POST['faculty'];
    $dob      = $_POST['dob'];

    // Photo Upload
    $photoName = $_FILES['photo']['name'];
    $photoTmp  = $_FILES['photo']['tmp_name'];
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $photoPath = $uploadDir . time() . "_" . basename($photoName);
    move_uploaded_file($photoTmp, $photoPath);

    // Insert into DB
    $stmt = $conn->prepare("
        INSERT INTO students (name, roll_no, class, faculty, photo, date_of_birth)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssss", $name, $roll_no, $class, $faculty, $photoPath, $dob);

    if ($stmt->execute()) {
        $message = "✅ Student added successfully!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        body {font-family: Arial, sans-serif; background:#f4f6f9; padding:20px;}
        .form-container {
            max-width:500px; margin:auto; background:#fff; padding:20px;
            border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);
        }
        input, select {
            width:100%; padding:10px; margin:8px 0;
            border:1px solid #ccc; border-radius:5px;
        }
        button {
            padding:10px 15px; border:none; border-radius:5px; cursor:pointer;
            background:#2ecc71; color:#fff; font-weight:bold;
        }
        button:hover {background:#27ae60;}
        .msg {margin:10px 0; color:green; font-weight:bold;}
        a {text-decoration:none; display:inline-block; margin-top:10px; color:#2c3e50;}
    </style>
</head>
<body>
    <div class="form-container">
        <h2>➕ Add New Student</h2>
        <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Full Name:</label>
            <input type="text" name="name" required>

            <label>Roll No:</label>
            <input type="text" name="roll_no" required>

            <label>Class:</label>
            <input type="text" name="class" required>

            <label>Faculty:</label>
            <select name="faculty" required>
                <option value="">-- Select Faculty --</option>
                <option value="Science">Science</option>
                <option value="Management">Management</option>
            </select>

            <label>Date of Birth:</label>
            <input type="date" name="dob" required>

            <label>Upload Photo:</label>
            <input type="file" name="photo" accept="image/*" required>

            <button type="submit" name="add_student">Add Student</button>
        </form>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
