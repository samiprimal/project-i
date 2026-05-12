<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $delete_id = $_POST["delete_id"];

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

    // Delete data from the "item" table based on the provided ID
    $sql = "DELETE FROM item WHERE id = $delete_id";

    if ($conn->query($sql) === TRUE) {
        echo "Data updated successfully.";
        $conn->close();

        // Redirect to read_data.php
        header("Location: dashboard.php?updated=delete_success");
        exit;
    } else {
        echo "Error deleting data: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
} else {
    echo "Invalid request. Please provide a valid item ID to delete.";
}
?>