<?php
session_start();
include "db.php";

if (!isset($_SESSION['uid'])) {
    die("Please login first.");
}

$role = $_SESSION['role'];

$query = "SELECT a.id, s.name, s.roll_number, a.present, a.absent, a.attendance_date
          FROM tbl_attendance a
          JOIN tbl_student s ON a.student_id = s.id";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head><title>Attendance</title></head>
<body>
<h2>Attendance Table</h2>
<p>Logged in as: <?= $_SESSION['name'] ?> (<?= $role ?>)</p>
<?php if($role=='admin') { ?>
<p><a href="add_attendance.php">Add Attendance Record</a></p>
<?php } ?>
<table border="1">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Roll Number</th>
  <th>Present</th>
  <th>Absent</th>
  <th>Date</th>
  <?php if($role=='admin') echo "<th>Actions</th>"; ?>
</tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= $row['roll_number'] ?></td>
  <td><?= $row['present'] ?></td>
  <td><?= $row['absent'] ?></td>
  <td><?= $row['attendance_date'] ?></td>
  <?php if($role=='admin') { ?>
    <td>
      <a href="edit_s.php?id=<?= $row['id'] ?>">Edit</a> |
      <a href="delete_s.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
  <?php } ?>
</tr>
<?php } ?>
</table>
</body>
</html>