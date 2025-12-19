<?php
require 'testdb.php'; 

if (!isset($_GET['id'])) {
    die("Course ID not found");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Course WHERE cid = ?");
$stmt->execute([$id]);


header("Location: manage_courses.php?deleted=1");
exit;