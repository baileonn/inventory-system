<?php
session_start();
require 'db.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$hash = md5($pass);

$sql = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$hash'");

if (mysqli_num_rows($sql) > 0) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
} else {
    echo "Invalid login.";
}
?>
