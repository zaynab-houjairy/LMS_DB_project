<?php
$serverName="DESKTOP-2EIK8VL\SQLEXPRESS";
$database="LMS_DB";
$username="lms-user";
$password="zaynab";

try {
    $conn = new PDO(
        "odbc:Driver={ODBC Driver 18 for SQL Server};Server=$serverName;Database=$database;Encrypt=no;",$username,$password
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>