<?php
session_start();
include "db.php";

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'admin') {
    die("Access denied.");
}

$students = $conn->query("SELECT id, name FROM tbl_student");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $present    = intval($_POST['present']);
    $absent     = intval($_POST['absent']);
    $date       = $_POST['attendance_date'];

    $conn->query("INSERT INTO tbl_attendance (student_id, present, absent, attendance_date)
                  VALUES ($student_id, $present, $absent, '$date')");

    header("Location: attendance.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Attendance</title></head>
<body>
<h2>Add Attendance Record</h2>
<form method="POST">
  Student:
  <select name="student_id" required>
    <?php while($s = $students->fetch_assoc()) { ?>
      <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
    <?php } ?>
  </select><br><br>
  Present: <input type="number" name="present" value="0" required><br><br>
  Absent: <input type="number" name="absent" value="0" required><br><br>
  Date: <input type="date" name="attendance_date" required><br><br>
  <button type="submit">Add Attendance</button>
</form>
</body>
</html>