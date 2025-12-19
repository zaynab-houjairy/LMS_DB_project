<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Teacher ID not found");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Teacher WHERE tid = ?");
$stmt->execute([$id]);


header("Location: manage_teachers.php?deleted=1");
exit;