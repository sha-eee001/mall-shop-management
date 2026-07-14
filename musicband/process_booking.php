<?php
session_start();
include 'connection.php';

// Check if the user is logged in by verifying if user_id exists in the session
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to make a booking.";
    exit(); // Exit if the user is not logged in
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID from the session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $band_id = $_POST['band_id'];
    $venue = $_POST['venue'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $additional_info = $_POST['additional_info'];

    // Validate if the selected date is in the future
    $selected_date = new DateTime($date);
    $today = new DateTime();
    $today->setTime(0, 0, 0); // Set the time to 00:00:00 for comparison

    // Check if the selected date is in the past
    if ($selected_date < $today) {
        echo "Booking cannot be made for past dates.";
        exit();
    }

    // Prepare and execute the database insertion
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (band_id, user_id, venue, date, time, additional_info) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$band_id, $user_id, $venue, $date, $time, $additional_info]);

        // Redirect to a success page after successful booking
        header("Location: success.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
