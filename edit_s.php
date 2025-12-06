<?php
session_start();
include "db.php";

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'admin') {
    die("Access denied.");
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $present = intval($_POST['present']);
    $absent  = intval($_POST['absent']);
    $date    = $_POST['attendance_date'];

    $conn->query("UPDATE tbl_attendance 
                  SET present=$present, absent=$absent, attendance_date='$date'
                  WHERE id=$id");
    header("Location: attendance.php");
    exit;
}

$res = $conn->query("SELECT * FROM tbl_attendance WHERE id=$id");
$row = $res->fetch_assoc();
$students = $conn->query("SELECT id, name FROM tbl_student");
?>
<!DOCTYPE html>
<html>
<head><title>Edit Attendance</title></head>
<body>
<h2>Edit Attendance Record</h2>
<form method="POST">
  Student: 
  <select name="student_id" disabled>
    <?php while($s = $students->fetch_assoc()) { ?>
      <option value="<?= $s['id'] ?>" <?= $s['id']==$row['student_id']?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
    <?php } ?>
  </select><br><br>
  Present: <input type="number" name="present" value="<?= $row['present'] ?>"><br><br>
  Absent: <input type="number" name="absent" value="<?= $row['absent'] ?>"><br><br>
  Date: <input type="date" name="attendance_date" value="<?= $row['attendance_date'] ?>"><br><br>
  <button type="submit">Save</button>
</form>
</body>
</html>