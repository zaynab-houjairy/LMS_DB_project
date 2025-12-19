<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Teacher ID missing");
}

$tid = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Teacher WHERE tid = ?");
$stmt->execute([$tid]);
$teacher = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$teacher) {
    die("Teacher not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = $_POST['tname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $addr  = $_POST['address'];

  $stmt = $conn->prepare("
    UPDATE Teacher
    SET tname = ?, email = ?, phone = ?, address = ?
    WHERE tid = ?
");

$stmt->execute([
    $name,
    $email,
    $phone,
    $addr,
    $tid
]);

    header("Location: edit_teacher.php?id=$tid&updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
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
    <h1>Edit Teacher</h1>

    <?php if (isset($_GET['updated'])): ?>
        <div class="success">
            ✅ Teacher updated successfully
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Teacher ID</label>
        <input type="text" value="<?= $teacher['tid'] ?>" disabled>

        <label>Name</label>
        <input type="text" name="tname" value="<?= $teacher['tname'] ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $teacher['email'] ?>">

        <label>Phone</label>
        <input type="text" name="phone" value="<?= $teacher['phone'] ?>">

        <label>Address</label>
        <input type="text" name="address" value="<?= $teacher['address'] ?>">

        <label>Specialization</label>
        <input type="text" name="specialization" value="<?= $teacher['specialization'] ?>" disabled>

        <button type="submit" class="btn">Save Changes</button>
    </form>

    <a href="manage_teachers.php" class="btn-back">← Back</a>
</div>

</body>
</html>