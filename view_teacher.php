<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Teacher ID not provided");
}

$tid = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Teacher WHERE tid = ?");
$stmt->execute([$tid]);
$teacher = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$teacher) {
    die("Teacher not found");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Teacher Profile</title>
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

        .profile-box {
            background-color: #f4f6f7;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 60%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #bdc3c7;
        }
        th, td {
            padding: 10px;
        }
        th {
            background-color: #ecf0f1;
        }

        .btn-back {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 12px;
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="manage_students.php">Manage Students</a>
    <a href="manage_teachers.php">Manage Teachers</a>
    <a href="manage_courses.php">Manage Courses</a>
    <a href="manage_materials.php">Manage Materials</a>
    <a href="manage_assignments.php">Manage Assignments</a>
</div>


<div class="main">
    <h1>Teacher Profile</h1>

    <div class="profile-box">
        <p><strong>ID:</strong> <?= $teacher['tid'] ?></p>
        <p><strong>Name:</strong> <?= $teacher['tname'] ?></p>
        <p><strong>Email:</strong> <?= $teacher['email'] ?></p>
        <p><strong>Phone:</strong> <?= $teacher['phone'] ?></p>
        <p><strong>Address:</strong> <?= $teacher['address'] ?></p>
        <p><strong>Specialization:</strong> <?= $teacher['specialization'] ?></p>
    </div>


    <a href="manage_teachers.php" class="btn-back">← Back to Teachers</a>
</div>

</body>
</html>