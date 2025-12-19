<!DOCTYPE html>
<html>
<head>
    <title>LMS Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            text-align: center;
            padding: 50px;
        }

        h1 {
            font-size: 40px;
            color: #2c3e50;
            margin-bottom: 40px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 20px 30px;
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            font-size: 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #3498db;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to the Learning Management System!</h1>

        <div class="buttons">
            <a href="manage_students.php" class="btn">Manage Students</a>
            <a href="manage_teachers.php" class="btn">Manage Teachers</a>
            <a href="manage_courses.php" class="btn">Manage Courses</a>
            <a href="manage_materials.php" class="btn">Manage Materials</a>
            <a href="manage_assignments.php" class="btn">Manage Assignments</a>
        </div>
    </div>
</body>
</html>