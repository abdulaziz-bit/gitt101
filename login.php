<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_number = intval($_POST['roll_number']);
    $name        = $conn->real_escape_string($_POST['name']);

    $res = $conn->query("SELECT * FROM tbl_student WHERE roll_number=$roll_number AND name='$name'");
    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $_SESSION['uid'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['roll_number'] = $row['roll_number'];

        // حدد رقم الأدمن حسب قاعدة بياناتك (مثلاً 999)
        $_SESSION['role'] = ($row['roll_number'] == 1) ? 'admin' : 'user';

        header("Location: attendance.php");
        exit;
    } else {
        $error = "بيانات خاطئة!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
  Name: <input name="name" required><br>
  Roll Number: <input name="roll_number" required><br>
  <button type="submit">Login</button>
</form>
</body>
</html>