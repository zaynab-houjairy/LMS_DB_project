<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Student ID missing");
}

$sid = $_GET['id'];

$stmt = $conn->prepare("SELECT sname FROM student WHERE sid = ?");
$stmt->execute([$sid]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found");
}

$stmt2 = $conn->prepare("
    SELECT 
        Course.cid,
        Course.cname AS title,
        enrollment.grade
    FROM enrollment, Course
     WHERE enrollment.course = Course.cid
     and enrollment.student = ?
");
$stmt2->execute([$sid]);
$grades = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Grades</title>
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

        table {
            width: 70%;
            border-collapse: collapse;
            margin-top: 15px;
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
    <h1>Grades – <?= $student['sname'] ?></h1>

    <?php if (count($grades) > 0): ?>
        <table>
            <tr>
                <th>Course ID</th>
                <th>Course Title</th>
                <th>Grade</th>
            </tr>
            <?php foreach ($grades as $g): ?>
            <tr>
                <td><?= $g['cid'] ?></td>
                <td><?= $g['title'] ?></td>
                <td><?= $g['grade'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No grades available for this student.</p>
    <?php endif; ?>

    <a href="view_student.php?id=<?= $sid ?>" class="btn-back">← Back to Profile</a>
</div>

</body>
</html>