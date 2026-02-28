<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login with return url
        header("Location: auth/login.php?redirect=../tables.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $table_id = $_POST['table_id'];
    $booking_time = $_POST['booking_time'];
    
    // Validate inputs
    if (empty($table_id) || empty($booking_time)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='tables.php';</script>";
        exit();
    }

    // Basic validation: Check if table is actually available (race condition possible but ignored for simple demo)
    $stmt = $conn->prepare("SELECT status FROM tables WHERE id = ?");
    $stmt->bind_param("i", $table_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $table = $result->fetch_assoc();

    if ($table['status'] !== 'available') {
         echo "<script>alert('Sorry, this table is no longer available.'); window.location.href='tables.php';</script>";
         exit();
    }
    $stmt->close();


    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert booking
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, table_id, booking_time, status) VALUES (?, ?, ?, 'confirmed')");
        $stmt->bind_param("iis", $user_id, $table_id, $booking_time);
        
        if (!$stmt->execute()) {
            throw new Exception("Booking failed: " . $stmt->error);
        }
        $stmt->close();

        // Update table status to reserved
        $update_stmt = $conn->prepare("UPDATE tables SET status = 'reserved' WHERE id = ?");
        $update_stmt->bind_param("i", $table_id);
        
        if (!$update_stmt->execute()) {
             throw new Exception("Table status update failed: " . $update_stmt->error);
        }
        $update_stmt->close();

        // Commit transaction
        $conn->commit();
        
        echo "<script>alert('Booking successful! We look forward to seeing you.'); window.location.href='tables.php';</script>";

    } catch (Exception $e) {
        // Rollback
        $conn->rollback();
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='tables.php';</script>";
    }
} else {
    header("Location: tables.php");
    exit();
}

$conn->close();
?>
