<?php
session_start();
include "db.php";

if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $roll = intval($_POST['roll_number']);
    $dob  = $_POST['dob'];
    $class= $conn->real_escape_string($_POST['class']);

    $conn->query("INSERT INTO tbl_student (name, roll_number, dob, class) VALUES ('$name', $roll, '$dob', '$class')");
    header("Location: admin_students.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>Add New Student</h2>
<form method="POST">
  Name: <input name="name" required><br>
  Roll Number: <input name="roll_number" required><br>
  DOB: <input type="date" name="dob" required><br>
  Class: <input name="class" required><br>
  <button type="submit">Add Student</button>
</form>
</body>
</html>