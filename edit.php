<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); }

require 'db.php';

$id = $_GET['id'];

// get current item info
$item = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT * FROM inventory WHERE id=$id"
));

if ($_POST) {
    $name = $_POST['item_name'];
    $qty  = $_POST['qty'];
    $price = $_POST['price'];

    mysqli_query($conn,
        "UPDATE inventory 
         SET item_name='$name', qty='$qty', price='$price' 
         WHERE id=$id"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Item</title></head>
<body>

<h2>Edit Item</h2>

<form method="POST">
    Item Name: <br>
    <input type="text" name="item_name" value="<?= $item['item_name'] ?>" required><br><br>

    Quantity: <br>
    <input type="number" name="qty" value="<?= $item['qty'] ?>" required><br><br>

    Price: <br>
    <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required><br><br>

    <button type="submit">Update Item</button>
</form>

<br>
<a href="index.php">Back</a>

</body>
</html>
