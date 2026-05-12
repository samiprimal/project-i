

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product Data</title>
    <link rel="stylesheet" type="text/css" href="./css/styles.css"> <!-- Include the styles.css file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1,h2 {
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
    <div class="container">
        <?php
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']); // Convert the ID to an integer for security

            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "greenharvest";

            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Validate and retrieve the updated student data from the form fields
                $updated_product = isset($_POST['product']) ? trim($_POST['product']) : '';
                $updated_quantity = isset($_POST['quantity']) ? trim($_POST['quantity']) : '';
                $updated_price = isset($_POST['price']) ? trim($_POST['price']) : '';

                // Validate required fields
                if (empty($updated_product) || empty($updated_quantity) || empty($updated_price)) {
                    echo "";
                } else {
                    // Check if a new photo is uploaded
                    if ($_FILES['new_photo']['error'] === 0) {
                        $new_photo_tmp = $_FILES['new_photo']['tmp_name'];
                        $new_photo_name = $_FILES['new_photo']['name'];
                        $new_photo_destination = "photos/" . $new_photo_name;

                        // Move the uploaded photo to the "uploads" directory
                        if (move_uploaded_file($new_photo_tmp, $new_photo_destination)) {
                            // UPDATE query to update the data in the "student" table with the new photo path
                            $sql = "UPDATE item SET product='$updated_product', quantity='$updated_quantity', price='$updated_price, photo='$new_photo_destination' WHERE id='$id'";
                        } else {
                            echo "Error uploading photo.";
                        }
                    } else {
                        // UPDATE query to update the data in the "student" table without changing the photo path
                        $sql = "UPDATE item SET product='$updated_product', quantity='$updated_quantity', price='$updated_price' WHERE id='$id'";
                    }

                    // After the query is executed successfully, display the success message and redirect
                    if (!empty($sql) && $conn->query($sql) === TRUE) {
                        echo "Data updated successfully.";
                        $conn->close();

                        // Redirect to dashboard.php
                        header("Location: dashboard.php?updated=success");
                        exit;
                    } else {
                        echo "Error updating data: " . $conn->error;
                    }
                }
            }

            $sql = "SELECT * FROM item WHERE id = $id";
            $result = $conn->query($sql);

            if ($result && $result->num_rows == 1) {
                $row = $result->fetch_assoc();
        ?>
                <h1>Product Management System</h1>
                
                <h2>Edit Student Data</h2>
                <form action="dbedit.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <div class="form-group">
                        <label for="Product">Product:</label>
                        <input type="text" name="product" value="<?php echo $row["product"]; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <input type="text" name="quantity" value="<?php echo $row["quantity"]; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input type="text" name="price" value="<?php echo $row["price"]; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="current_photo">Current Photo:</label>
                        <img src="<?php echo $row["photo"]; ?>" width="100" alt="Current Photo">
                    </div>
                    <div class="form-group">
                        <label for="new_photo">New Photo:</label>
                        <input type="file" name="new_photo">
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Update">
                    </div>
                </form>
        <?php
            } else {
                echo "Product not found.";
            }

            $conn->close();
        } else {
            echo "Invalid request.";
        }
        ?>
    </div>
</body>
</html>
