<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); }

require 'db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM inventory WHERE id=$id");

header("Location: index.php");
exit;
?>
