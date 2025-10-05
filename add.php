<?php
include('database.php');

if(isset($_POST['submit'])){
    $price = $_POST['price'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $target = "images/".basename($image);

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO products (image, price) VALUES (?, ?)");
        $stmt->bind_param("ss", $image, $price);
        if($stmt->execute()){
            $message = "Product uploaded successfully!";
        } else {
            $message = "Database error!";
        }
    } else {
        $message = "Failed to upload image!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Product</title>
    <style>
        .message { margin: 20px; font-weight: bold; color: #0f0; font-size: 200%; transition: opacity 0.5s; }
        .hidden{opacity: 0;visibility: hidden;}
    </style>
</head>
<body style="background-color: #141d26; color: white; text-align: center;">
<h1 style="font-size:600%; margin-top:40%; ">Add New Product</h1>

<?php if(!empty($message)) echo "<div class='message' id='message'>$message</div>"; ?>

<form method="post" enctype="multipart/form-data">
    <label for="image" style="font-size: 500%;">Product Image:</label><br><br>
    <input type="file" id="image" name="image" accept="image/*" required style="width: 50%; padding: 40px; font-size: 200%;"><br><br>
    <label for="price" style="font-size: 400%;">Price:</label>
    <input type="number" id="price" name="price" required style="width: 30%; padding: 10px; font-size: 300%; border-radius: 10px;"><br><br>
    <input type="submit" value="Add Product"  name="submit" style="padding: 15px 30px; font-size: 250%; background-color: #243447; color: white; border: none; border-radius: 10px; cursor: pointer;">
</form>

</body>
</html>
<script>
    setTimeout(() => {
        const message = document.getElementById('message');
        if(message){
            message.classList.add('hidden');
        }
    }, 3000);
</script>


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>

    <br><br><br><br>
    <h1>Add New Product</h1>
    <form action="/submit_product" method="post" enctype="multipart/form-data">
        
    </form>
     -->