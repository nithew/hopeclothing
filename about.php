<?php
include('database.php');

// Run the query
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="hope.css">
</head>
<body style="background-color:#141d26; color:#e2e2d2;">

    <center>
        <div class="div1">
            <center><img src="hopebanner.png"></center>
        </div>
    </center>

    <br>
    <a href="index.html" class="head" style="position:sticky;"><b>&lt; Products</b></a>
    <br><br><br>

    <?php
    // Loop through the products
    while($row = $result->fetch_assoc()){
        echo "<center>";
            echo '<div style="width: max-content; height: max-content; border-radius:10px; border: solid 1px #243447; padding:10px;">';
                echo '<div class="div3">';
                    echo '<img src="images/' . $row['image'] . '" width="200">';
                echo '</div>';
                echo '<h4>Price: ' . $row['price'] . "</h4>";
            echo '</div>';
        echo '</center>';
        echo '<br>';
    }

    // Close connection after fetching results
    $conn->close();
    ?>

</body>
</html>

