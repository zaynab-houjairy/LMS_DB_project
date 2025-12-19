<?php
require 'testdb.php'; 

if (!isset($_GET['id'])) {
    die("Student ID not found");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Student WHERE sid = ?");
$stmt->execute([$id]);


header("Location: manage_students.php?deleted=1");
exit;