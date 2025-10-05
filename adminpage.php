<?php
include('database.php');
$result = $conn->query("SELECT DISTINCT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC); // fetch all rows into an array
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
</head>
<link rel="stylesheet" href="hopeowner.css">
<body style="background-color: #141d26;">
    <h1 style="color: white; font-size: 450%;">Welcome, H<span style="color: red;">O</span>PE</h1>
    <br>
    <center>
        <button style="width: 200px;
            height: 50px;
            border-radius: 10px;
            background-color: #243447;
            color: white;
            font-size: 20px;
            line-height: 50px;" onclick="window.location.href='add.php'">
                Add Product
        </button>
    </center>
    <br><br>
    <!--image-->
    <?php foreach($products as $row): ?>
        <center>
            <div style="width: max-content; height: max-content; border-radius:10px; border: solid 1px #243447; padding:10px;">
                <div class="div3">
                    <img src="images/<?= $row['image'] ?>" width="200">
                </div>
                <h4>Price: <?= $row['price'] ?></h4>
            </div>
        </center><br>
    <?php endforeach; ?>
</body>
</html>