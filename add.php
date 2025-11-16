<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); }

require 'db.php';

if ($_POST) {
    $name = $_POST['item_name'];
    $qty  = $_POST['qty'];
    $price = $_POST['price'];

    mysqli_query($conn, "INSERT INTO inventory (item_name, qty, price)
                         VALUES ('$name', '$qty', '$price')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Item</title></head>
<body>

<h2>Add New Item</h2>

<form method="POST">
    Item Name: <br>
    <input type="text" name="item_name" required><br><br>

    Quantity: <br>
    <input type="number" name="qty" required><br><br>

    Price: <br>
    <input type="number" step="0.01" name="price" required><br><br>

    <button type="submit">Save Item</button>
</form>

<br>
<a href="index.php">Back</a>

</body>
</html>
