<?php
require 'testdb.php';

$stmt =$conn->query("SELECT * FROM Material");
$materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Materials</title>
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
        <h1>Manage Materials</h1>
        <a href="add_material.php" class="btn btn-add">Add Material</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
            <?php foreach($materials as $m): ?>
            <tr>
                <td><?= $m['mid'] ?></td>
                <td><?= $m['title'] ?></td>
                <td>
                    <a href="view_material.php?id=<?= $m['mid'] ?>" class="btn btn-view">View </a>
                    <a href="edit_material.php?id=<?= $m['mid'] ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_material.php?id=<?= $m['mid'] ?>"
   onclick="return confirm('Are you sure want to delete this course ?');"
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