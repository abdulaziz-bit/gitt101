<?php
session_start();
include "db.php";


if (!isset($_SESSION['uid']) || $_SESSION['roll_number'] != 1) {
    die("Access denied.");
}


$result = $conn->query("SELECT * FROM tbl_student ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Students</title>
</head>
<body>
<h2>قائمة الطلاب</h2>
<a href="add_student.php">Add New Student</a><br><br>
<table border="1">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll Number</th>
    <th>DOB</th>
    <th>Class</th>
    <th>Actions</th>
  </tr>
  <?php while($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= $row['roll_number'] ?></td>
    <td><?= $row['dob'] ?></td>
    <td><?= htmlspecialchars($row['class']) ?></td>
    <td>
      <a href="edit_student.php?id=<?= $row['id'] ?>">Edit</a> |
      <a href="delete_student.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>