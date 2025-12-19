<?php
require 'testdb.php';

$coursesStmt = $conn->prepare("
    SELECT 
        c.cid,
        c.cname,
        t.tid,
        t.specialization
    FROM Course c
    JOIN Teacher t ON c.tid = t.tid
");
$coursesStmt->execute();
$courses = $coursesStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $aid      = $_POST['aid'];
    $cid      = $_POST['cid'];
    $due_date = $_POST['due_date'];

    $getTeacher = $conn->prepare("SELECT tid FROM Course WHERE cid = ?");
    $getTeacher->execute([$cid]);
    $tid = $getTeacher->fetchColumn();

    if (!$tid) {
        die("❌ Invalid course selected");
    }

    $check = $conn->prepare("SELECT COUNT(*) FROM Assignment WHERE aid = ?");
    $check->execute([$aid]);

    if ($check->fetchColumn() > 0) {
        die("❌ Assignment ID already exists");
    }

    $stmt = $conn->prepare("
        INSERT INTO Assignment (aid, cid, tid, due_date)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$aid, $cid, $tid, $due_date]);

    header("Location: manage_assignments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Assignment</title>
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
            width: 420px;
            background-color: #f4f6f7;
            padding: 20px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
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

<div class="sidebar">
    <a href="manage_students.php">Manage Students</a>
    <a href="manage_teachers.php">Manage Teachers</a>
    <a href="manage_courses.php">Manage Courses</a>
    <a href="manage_materials.php">Manage Materials</a>
    <a href="manage_assignments.php">Manage Assignments</a>
</div>

<div class="main">
    <h1>Add Assignment</h1>

    <form method="post">

        <label>Assignment ID</label>
        <input type="text" name="aid" required>

        <label>Due Date</label>
        <input type="date" name="due_date" required>

        <label>Course</label>
        <select name="cid" required>
            <option value="">-- Select Course --</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['cid'] ?>">
                    <?= $course['cid'] ?> - <?= $course['cname'] ?>
                    (Teacher: <?= $course['specialization'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Save Assignment</button>
    </form>

    <a href="manage_assignments.php" class="btn-back">← Back</a>
</div>

</body>
</html>