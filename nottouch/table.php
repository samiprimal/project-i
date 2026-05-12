<?php
// Database configuration
$hostname = 'localhost';  // MySQL server hostname
$username = 'root'; // MySQL username
$password = ''; // MySQL password
$databaseName = 'greenharvest'; // Database name

// Create a connection
$connection = new mysqli($hostname, $username, $password, $databaseName);

// Check the connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}



// SQL query to create the "student" table
$sql = "CREATE TABLE IF NOT EXISTS item (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product VARCHAR(50) NOT NULL,
    quantity INT(5) NOT NULL,
    price INT(6) NOT NULL,
    photo VARCHAR(255) NOT NULL
)";

if ($connection->query($sql) === TRUE) {
    echo "Table 'item' created successfully";
} else {
    echo "Error creating table: student: " . $connection->error;
}

// Close the connection
$connection->close();
?>