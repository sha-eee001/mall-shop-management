<?php
// Start the session
session_start();
error_log(print_r($_SESSION, true));

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['band_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'band') {
    header("Location: band_login.php");
    exit();
}

// Include database configuration
include('connection.php');

// Get band data from the session
$band_id = $_SESSION['band_id'];

// Fetch band information
try {
    $query = $pdo->prepare("SELECT * FROM band_table WHERE band_id = :band_id");
    $query->execute(['band_id' => $band_id]);
    $band = $query->fetch(PDO::FETCH_ASSOC);

    if (!$band) {
        die("Band not found.");
    }
} catch (PDOException $e) {
    die("Failed to fetch band information: " . $e->getMessage());
}

// Fetch booking information for the band
try {
    $bookings_query = $pdo->prepare("SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.user_id WHERE b.band_id = :band_id ORDER BY b.date DESC");
    $bookings_query->execute(['band_id' => $band_id]);
    $bookings = $bookings_query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Failed to fetch bookings: " . $e->getMessage());
}

// Approve or decline booking
// Approve or decline booking
if (isset($_POST['action'], $_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    try {
        // Check the action and set the status accordingly
        $status = $action === 'approve' ? 'approved' : 'declined';
        $update_query = $pdo->prepare("UPDATE bookings SET status = :status WHERE booking_id = :booking_id");
        $update_query->execute(['status' => $status, 'booking_id' => $booking_id]);
        $message = "Booking {$status} successfully.";
        
        // Refresh the bookings after update
        $bookings_query->execute(['band_id' => $band_id]);
        $bookings = $bookings_query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Failed to update booking: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Band Dashboard - Manage Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .dashboard {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .approve-btn, .decline-btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 0.9em;
        }
        .approve-btn {
            background-color: #4CAF50;
            color: white;
        }
        .decline-btn {
            background-color: #f44336;
            color: white;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($band['band_name']); ?>!</h1>
    
    <?php if (isset($message)): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h2>Your Bookings</h2>
    <?php if (count($bookings) > 0): ?>
        <table>
            <tr>
                <th>User</th>
                <th>Date</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking['username']); ?></td>
                    <td><?php echo htmlspecialchars($booking['date']); ?></td>
                    <td><?php echo htmlspecialchars($booking['venue']); ?></td>
                    <td><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></td>
                    <td>
                        <?php if ($booking['status'] === 'pending'): ?>
                            <form method="POST" action="">
                                <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['booking_id']); ?>">
                                <div class="action-buttons">
                                    <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
                                    <button type="submit" name="action" value="decline" class="decline-btn">Decline</button>
                                </div>
                            </form>
                           

                        <?php else: ?>
                            <span><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>


