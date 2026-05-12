<?php
@include("nav.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Gallery</title>
    <style>
        <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .gallery {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        margin: 20px;
    }

    .item {
        width: 30%; /* Three items per row */
        background-color: #fff;
        border: 1px solid #ddd;
        margin: 10px;
        padding: 15px;
        box-sizing: border-box;
    }

    .item img {
        width: 100%;
        height: auto;
    }

    h2 {
        margin-top: 10px;
    }

    form {
        margin-top: 10px;
    }
</style>

    </style>
</head>
<body>
    <div class="gallery">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "greenharvest";

        // Create a connection to the existing database
        $conn = new mysqli($servername, $username, $password, $database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Retrieve item data from the "item" table
        $sql = "SELECT product, quantity, price, photo FROM item";
        $result = $conn->query($sql);

        if ($result !== false && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $product = htmlspecialchars($row['product']);
                $quantity = htmlspecialchars($row['quantity']);
                $price = htmlspecialchars($row['price']);
                $photo = htmlspecialchars($row['photo']);
        ?>
        <div class="item">
            <img src="<?php echo $photo; ?>" alt="<?php echo $product; ?>" style="width: 200px; height: 125px;">
            <h2><?php echo $product; ?></h2>
            <p>Quantity: <?php echo $quantity; ?></p>
            <p>Price: <?php echo $price; ?></p>
            <form action="form.php">
                <input type="submit" value="Add to cart">
            </form>
        </div>
        <?php
            }
        } else {
            echo "No item records found.";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
<?php
@include("footer.php")
?>