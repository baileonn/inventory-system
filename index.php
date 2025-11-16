<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

$items = mysqli_query($conn, "SELECT * FROM inventory");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
</head>
<body>

<h2>Inventory List</h2>
<p>Welcome, <?= $_SESSION['user'] ?> | <a href="logout.php">Logout</a></p>

<a href="add.php">Add New Item</a>

<table border="1" cellpadding="10" style="margin-top:20px;">
    <tr>
        <th>Item</th>
        <th>Quantity</th>
        <th>Price</th>
        <th colspan="2">Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($items)) { ?>
    <tr>
        <td><?= $row['item_name'] ?></td>
        <td><?= $row['qty'] ?></td>
        <td><?= number_format($row['price'], 2) ?></td>
        <td><a href="edit.php?id=<?= $row['id'] ?>">Edit</a></td>
        <td><a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">Delete</a></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
