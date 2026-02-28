<?php
require 'config/db.php';

$sql = file_get_contents('database.sql');

if ($conn->multi_query($sql)) {
    echo "Database and tables created successfully!";
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    // Prepare next result set
    } while ($conn->next_result());
}
else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
