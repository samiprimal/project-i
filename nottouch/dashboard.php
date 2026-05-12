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
    <title>Product Management System</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <h1>GreenHarvest Management System</h1>
    <div class="navbar">
        <a href="addproduct.php">Add Product</a>
        <a href="logout.php">Logout</a> <!-- Add this link -->
    </div>
    <br><br>

    
    
    <!-- Display the list of students from the database in a table -->
    <h2>Product List:</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Photo</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php
        // Fetch data from the database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "greenharvest";

        // Create a connection to the existing database
        $conn = new mysqli($servername, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // SELECT query to fetch data from the "student" table
        $sql = "SELECT * FROM item";

        // Execute the query
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["product"] . "</td>";
                echo "<td>" . $row["quantity"] . "</td>";
                echo "<td>" . $row["price"] . "</td>";
                echo "<td><img src='" . $row["photo"] . "' width='100'></td>";
                echo "<td>
                    <form action='dbedit.php?id=" . $row["id"] . "' method='post'>
                        <input type='submit' value='Edit'>
                    </form>
                  </td>";
                echo "<td><form action='dbdelete.php' method='post'>
                          <input type='hidden' name='delete_id' value='" . $row["id"] . "'>
                          <input type='submit' value='Delete'>
                      </form></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No data found.</td></tr>";
        }

        // Close the database connection
        $conn->close();
        ?>
    </table>
    <!-- JavaScript code to show the prompt for success message -->
<script>
    const urlParams = new URLSearchParams(window.location.search);
    const updated = urlParams.get('updated');
    if (updated === 'success') {
        alert('Data updated successfully.');
    }
    if (updated === 'insert_success') {
        alert('Data inserted successfully.');
    }
    if (updated === 'delete_success') {
        alert('Data deleted successfully.');
    }

</script>

</body>
</html>