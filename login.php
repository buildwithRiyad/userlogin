<?php
$conn = new mysqli("localhost", "root", "", "user_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$user' OR email='$user'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($pass, $row['password'])) {
        echo " Login successful! Welcome, " . $row['fullname'] . " (" . $row['email'] . ")";
    } else {
        echo " Wrong password!";
    }
} else {
    echo " User not found!";
}

$conn->close();
?>
