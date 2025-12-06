<?php
session_start();
include "db.php";

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'admin') {
    die("Access denied.");
}

$id = intval($_GET['id']);
$conn->query("DELETE FROM tbl_attendance WHERE id=$id");
header("Location: attendance.php");
exit;