<?php
session_start();
include("connection.php");

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check if booking_id is provided via POST
if (isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    
    try {
        // Prepare and execute the delete statement
        $delete_query = $pdo->prepare("DELETE FROM bookings WHERE booking_id = :booking_id");
        $delete_query->execute(['booking_id' => $booking_id]);

        // Check if any rows were affected (deleted)
        if ($delete_query->rowCount() > 0) {
            // Redirect back to the admin panel after deletion
            header("Location: admin.php");
            exit();
        } else {
            echo "No booking found with that ID.";
        }

    } catch (PDOException $e) {
        echo "Failed to delete booking: " . $e->getMessage();
    }
} else {
    echo "Invalid request. No booking ID provided.";
}
?>

