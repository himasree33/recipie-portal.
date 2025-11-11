<?php
// Include the database connection
include 'includes/db.php';

// Fetch all the tables in the database
$sql = "SHOW TABLES";
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    echo "<h1>Tables in the Database</h1>";
    echo "<ul>";
    // Loop through the results and display each table name
    while ($row = $result->fetch_row()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "Error fetching tables: " . $conn->error;
}
?>
