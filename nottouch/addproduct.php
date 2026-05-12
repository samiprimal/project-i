<?php
    session_start();

    // Check if the user is authenticated
    if (!isset($_SESSION["id"])) {
        header("Location: login.php"); // Redirect to login page
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Information of the product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
        }

        form {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Products Information Form</h1>
    <form action="dbaddproduct.php" method="post" enctype="multipart/form-data">
        <label for="product">Product:</label>
        <input type="text" id="product" name="product" placeholder="Enter the Product" required>
        <br>
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" placeholder="Enter the Quantity "required>
        <br>
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" placeholder="Enter the Price of 1kg" required>
        <br>
        <label for="photo">Photo:</label>
        <input type="file" id="photo" name="photo" required>
        <br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
