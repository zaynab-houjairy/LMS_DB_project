<?php
require 'testdb.php'; 

if (!isset($_GET['id'])) {
    die("Material ID not found");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Material WHERE mid = ?");
$stmt->execute([$id]);


header("Location: manage_materials.php?deleted=1");
exit;