<?php
require 'testdb.php';

$stmt =$conn->query("SELECT * FROM Teacher");
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Teachers</title>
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
            margin-bottom: 5px;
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

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            margin-right: 5px;
            font-size: 14px;
        }
        .btn-add {
            background-color: #27ae60;
        }
        .btn-view {
            background-color: #2980b9;
        }
        .btn-edit {
            background-color: #f39c12;
        }
        .btn-delete {
            background-color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #bdc3c7;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #ecf0f1;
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
        <h1>Manage Teachers</h1>
        <a href="add_teachers.php" class="btn btn-add">Add Teacher</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
            <?php foreach($teachers as $t): ?>
            <tr>
                <td><?= $t['tid'] ?></td>
                <td><?= $t['tname'] ?></td>
                <td><?= $t['email'] ?></td>
                <td><?= $t['phone'] ?></td>
                <td>
                    <a href="view_teacher.php?id=<?= $t['tid'] ?>" class="btn btn-view">View Profile</a>
                    <a href="edit_teacher.php?id=<?= $t['tid'] ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_teacher.php?id=<?= $t['tid'] ?>"
   onclick="return confirm('Are you sure want to delete this teacher ?');"
   class="btn btn-delete">
   Delete
</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>