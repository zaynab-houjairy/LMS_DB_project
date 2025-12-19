<?php
require 'testdb.php';

$assignmentStmt = $conn->prepare("SELECT aid  FROM Assignment");
$assignmentStmt->execute();
$assignments = $assignmentStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sid   = $_POST['sid'];
    $name  = $_POST['sname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $addr  = $_POST['address'];
    $year  = $_POST['year_level'];
    $bdate = $_POST['bdate'];
    $aid = $_POST['aid'];

    $stmt = $conn->prepare("
        INSERT INTO Student (sid, aid, sname, bdate, email, phone, address, year_level)
        VALUES (?, ?,? ,?, ?, ?, ?, ?)
    ");

    $stmt->execute([$sid, $aid, $name, $bdate, $email, $phone, $addr, $year]);

    header("Location: manage_students.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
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
    <h1>Add Student</h1>

    <form method="post">
        <label>Student ID</label>
        <input type="text" name="sid" required>

        <label>Name</label>
        <input type="text" name="sname" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Address</label>
        <input type="text" name="address">

        <label>Year Level</label>
        <input type="number" name="year_level">
        
        <label>Birthday date</label>
        <input type="date" name="bdate">

        <label>Assignment ID:</label>
        <select name="aid" required>
          <option value="">-- Select Assignment --</option>
            <?php foreach ($assignments as $assignment): ?>
          <option value="<?= $assignment['aid'] ?>">
            <?= $assignment['aid'] ?>
          </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Save Student</button>
    </form>

    <a href="manage_students.php" class="btn-back">← Back</a>
</div>

</body>
</html>