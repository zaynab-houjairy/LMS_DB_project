<?php
require 'testdb.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tid   = $_POST['tid'];
    $name  = $_POST['tname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $addr  = $_POST['address'];
    $specialization  = $_POST['specialization'];

    $stmt = $conn->prepare("
        INSERT INTO Teacher (tid, tname, phone, email, address, specialization)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([$tid, $name, $phone, $email, $addr, $specialization]);

    header("Location: manage_teachers.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
        }

        .sidebar {
            width: 200px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 15px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }

        .main {
            flex: 1;
            padding: 20px;
        }

        h1 {
            color: #2c3e50;
        }

        form {
            width: 400px;
            background-color: #f4f6f7;
            padding: 20px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        .btn {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #1e8449;
        }

        .btn-back {
            display: inline-block;
            margin-top: 10px;
            color: #2980b9;
            text-decoration: none;
        }

    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <a href="manage_students.php">Manage Students</a>
    <a href="manage_teachers.php">Manage Teachers</a>
    <a href="manage_courses.php">Manage Courses</a>
    <a href="manage_materials.php">Manage Materials</a>
    <a href="manage_assignments.php">Manage Assignments</a>
</div>

<!-- Main -->
<div class="main">
    <h1>Add Teacher</h1>

    <form method="post">
        <label>Teacher ID</label>
        <input type="text" name="tid" required>

        <label>Name</label>
        <input type="text" name="tname" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Address</label>
        <input type="text" name="address">

        <label>specialization</label>
        <input type="text" name="specialization">

        <button type="submit" class="btn">Save Teacher</button>
    </form>

    <a href="manage_teachers.php" class="btn-back">← Back</a>
</div>

</body>
</html>