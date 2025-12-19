<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Student ID not provided");
}

$sid = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Student WHERE sid = ?");
$stmt->execute([$sid]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found");
}

$stmt2 = $conn->prepare("
    SELECT Course.cname, enrollment.grade
    FROM enrollment ,Course
    WHERE enrollment.course = course.cid
    and enrollment.student = ?
");
$stmt2->execute([$sid]);
$courses = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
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
        .btn-grades {
    padding: 8px 12px;
    background-color: #8e44ad;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
     text-decoration: none;
    margin-bottom: 15px;
}
.btn-grades:hover {
    background-color: #732d91;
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
    <h1>Student Profile</h1>

    <div class="profile-box">
        <p><strong>ID:</strong> <?= $student['sid'] ?></p>
        <p><strong>Name:</strong> <?= $student['sname'] ?></p>
        <p><strong>Email:</strong> <?= $student['email'] ?></p>
        <p><strong>Phone:</strong> <?= $student['phone'] ?></p>
        <p><strong>Address:</strong> <?= $student['address'] ?></p>
        <p><strong>Year Level:</strong> <?= $student['year_level'] ?></p>
    </div>

    <h2>Enrolled Courses</h2>

    <?php if (count($courses) > 0): ?>
        <table>
            <tr>
                <th>Course Name</th>
                <th>Grade</th>
            </tr>
            <?php foreach ($courses as $c): ?>
            <tr>
                <td><?= $c['cname'] ?></td>
                <td><?= $c['grade'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>This student is not enrolled in any course.</p>
    <?php endif; ?>

    <a href="manage_students.php" class="btn-back">← Back to Students</a>
    <a href="view_grades.php?id=<?= $student['sid']?>" class="btn-grades">View Grades</a>
</div>

</body>
</html>