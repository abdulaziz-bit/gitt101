<?php

echo "<pre>";

echo "Testing MySQL Connection...\n";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = @new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌
 ERROR: " . $conn->connect_error);
}

echo "✅
 Connected to MySQL successfully!\n";
echo "Checking if database exists...\n";

$result = $conn->query("SHOW DATABASES LIKE '$dbname'");

if($result->num_rows > 0){
    echo "✅
 Database '$dbname' FOUND!";
} else {
    echo "❌
 Database '$dbname' NOT FOUND in MySQL!";
}

?>