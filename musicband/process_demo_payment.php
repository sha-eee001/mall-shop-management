<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate payment processing
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];

    // Simulated payment result
    $transaction_id = uniqid('TRANS_');
    $payment_status = 'COMPLETED'; // Simulated status

    // Display a confirmation page
    echo "<h1>Payment Successful!</h1>";
    echo "<p><strong>Transaction ID:</strong> {$transaction_id}</p>";
    echo "<p><strong>Booking ID:</strong> {$booking_id}</p>";
    echo "<p><strong>Amount Paid:</strong> \${$amount}</p>";
    echo "<p><strong>Status:</strong> {$payment_status}</p>";
    echo '<a href="index.php">Go Back to Home</a>';
} else {
    echo "<h1>Invalid Request</h1>";
}
?>
