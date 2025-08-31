<?php
$conn = new mysqli("localhost", "root", "", "user_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$user = $_POST['username'];
$pass = $_POST['password'];
$phone = $_POST['phone'];


$check_sql = "SELECT * FROM users WHERE email='$email' OR username='$user'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    echo "Email or Username already taken. Please try again.";
} else {
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, username, password, phone) 
            VALUES ('$fullname', '$email', '$user', '$hashed_pass', '$phone')";

    if ($conn->query($sql) === TRUE) {
        echo " Registration successful! <a href='index.html'>Login now</a>";
    } else {
        echo " Error: " . $conn->error;
    }
}

$conn->close();
?>
