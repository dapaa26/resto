<?php
require 'config/db.php';

// SQL to create tables table
$sql_tables = "CREATE TABLE IF NOT EXISTS `tables` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `table_number` varchar(10) NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('available','reserved','occupied') DEFAULT 'available',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `table_number` (`table_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_tables) === TRUE) {
    echo "Table 'tables' created successfully\n";
} else {
    echo "Error creating table 'tables': " . $conn->error . "\n";
}

// SQL to create bookings table
$sql_bookings = "CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `booking_time` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `table_id` (`table_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_bookings) === TRUE) {
    echo "Table 'bookings' created successfully\n";
} else {
    echo "Error creating table 'bookings': " . $conn->error . "\n";
}

// Insert dummy data for tables
$sql_data = "INSERT IGNORE INTO `tables` (`table_number`, `capacity`, `status`) VALUES
('T1', 2, 'available'),
('T2', 2, 'available'),
('T3', 4, 'available'),
('T4', 4, 'available'),
('T5', 6, 'available'),
('T6', 8, 'reserved');";

if ($conn->query($sql_data) === TRUE) {
    echo "Dummy data inserted into 'tables' successfully\n";
} else {
    echo "Error inserting data: " . $conn->error . "\n";
}

$conn->close();
?>
