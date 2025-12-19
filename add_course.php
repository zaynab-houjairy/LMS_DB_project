<?php
require 'testdb.php';

$teachersStmt = $conn->prepare("SELECT tid, specialization FROM Teacher");
$teachersStmt->execute();
$teachers = $teachersStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $cid   = $_POST['cid'];
    $name  = $_POST['cname'];
    $description = $_POST['description'];
    $tid = $_POST['tid'];

    $stmt = $conn->prepare("
        INSERT INTO Course (cid, tid, cname, description)
        VALUES (?, ?,? ,?)
    ");

    $stmt->execute([$cid, $tid, $name, $description]);

    header("Location: manage_courses.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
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
        select {
    width: 100%;         
    padding: 10px;        
    font-size: 16px;     
    border-radius: 5px;  
    border: 1px solid #ccc; 
    box-sizing: border-box;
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
    <h1>Add Course</h1>

    <form method="post">
        <label>Course ID</label>
        <input type="text" name="cid" required>

        <label>Name</label>
        <input type="text" name="cname" required>

        <label>Teacher</label>
        <select name="tid" required>
          <option value="">-- Select Teacher --</option>
            <?php foreach ($teachers as $teacher): ?>
          <option value="<?= $teacher['tid'] ?>">
            <?= $teacher['tid'] ?> - <?= $teacher['specialization'] ?>
          </option>
            <?php endforeach; ?>
        </select>

        <label>description</label>
        <input type="text" name="description"  required>

        <button type="submit" class="btn">Save Course</button>
    </form>

    <a href="manage_courses.php" class="btn-back">← Back</a>
</div>

</body>
</html>