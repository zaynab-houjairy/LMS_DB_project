<?php
require 'testdb.php';

if (!isset($_GET['id'])) {
    die("Assignment ID not found");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Assignment WHERE aid = ?");
$stmt->execute([$id]);

header("Location: manage_assignments.php?deleted=1");
exit;