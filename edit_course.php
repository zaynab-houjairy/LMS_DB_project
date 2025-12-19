<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Course ID missing");
}

$cid = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Course WHERE cid = ?");
$stmt->execute([$cid]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = $_POST['cname'];
    $tid   = $_POST['tid'];
    $descr  = $_POST['description'];

  $stmt = $conn->prepare("
    UPDATE Course
    SET cname = ?, tid = ?, description = ?
    WHERE cid = ?
");

$stmt->execute([
    $name,
    $tid,
    $descr,
    $cid
]);

    header("Location: edit_course.php?id=$cid&updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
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
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #d68910;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            width: 400px;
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

<div class="sidebar">
    <a href="manage_students.php">Manage Students</a>
    <a href="manage_teachers.php">Manage Teachers</a>
    <a href="manage_courses.php">Manage Courses</a>
    <a href="manage_materials.php">Manage Materials</a>
    <a href="manage_assignments.php">Manage Assignments</a>
</div>


<div class="main">
    <h1>Edit Course</h1>

    <?php if (isset($_GET['updated'])): ?>
        <div class="success">
            ✅ Course updated successfully
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Course ID</label>
        <input type="text" value="<?= $course['cid'] ?>" disabled>

        <label>Name</label>
        <input type="text" name="cname" value="<?= $course['cname'] ?>" required>

        <label>Teacher ID</label>
        <input type="text" name="tid" value="<?= $course['tid'] ?>">

        <label>Description</label>
        <input type="text" name="description" value="<?= $course['description'] ?>">

        <button type="submit" class="btn">Save Changes</button>
    </form>

    <a href="manage_courses.php" class="btn-back">← Back</a>
</div>

</body>
</html>