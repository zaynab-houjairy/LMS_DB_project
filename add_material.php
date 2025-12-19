<?php
require 'testdb.php';

$coursesStmt = $conn->prepare("SELECT cid ,cname FROM Course");
$coursesStmt->execute();
$courses = $coursesStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mid   = $_POST['mid'];
    $title  = $_POST['title'];
    $cid = $_POST['cid'];

    $stmt = $conn->prepare("
        INSERT INTO Material (mid, cid, title)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([$mid, $cid, $title]);

    header("Location: manage_materials.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Material</title>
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
    <h1>Add Material</h1>

    <form method="post">
        <label>Material ID</label>
        <input type="text" name="mid" required>

        <label>Title</label>
        <input type="text" name="title" required>

        <label>Course </label>
        <select name="cid" required>
          <option value="">-- Select Course --</option>
            <?php foreach ($courses as $course): ?>
          <option value="<?= $course['cid'] ?>">
            <?= $course['cid'] ?> - <?= $course['cname'] ?>
          </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Save Material</button>
    </form>

    <a href="manage_materials.php" class="btn-back">← Back</a>
</div>

</body>
</html>