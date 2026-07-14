<?php
// Start the session
session_start();
error_log(print_r($_SESSION, true));

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Include database configuration
include('connection.php');

// Get user data from the session
$user_id = $_SESSION['user_id'];

// Fetch user information
try {
    $query = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
    $query->execute(['user_id' => $user_id]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found.");
    }
} catch (PDOException $e) {
    die("Failed to fetch user information: " . $e->getMessage());
}

// Fetch booking information with band name
try {
    $bookings_query = $pdo->prepare("
        SELECT b.*, ba.band_name 
        FROM bookings b 
        LEFT JOIN band_table ba ON b.band_id = ba.band_id 
        WHERE b.user_id = :user_id 
        ORDER BY b.date DESC
    ");
    $bookings_query->execute(['user_id' => $user_id]);
    $bookings = $bookings_query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Failed to fetch bookings: " . $e->getMessage());
}

// Cancel booking
if (isset($_POST['cancel_booking_id'])) {
    $booking_id = $_POST['cancel_booking_id'];

    try {
        // Update the booking status to 'cancelled'
        $update_query = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = :booking_id");
        $update_query->execute(['booking_id' => $booking_id]);
        $message = "Booking cancelled successfully.";

        // Refresh the bookings after update
        $bookings_query->execute(['user_id' => $user_id]);
        $bookings = $bookings_query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Failed to cancel booking: " . $e->getMessage();
    }
}

// Approve band and update related bookings
if (isset($_GET['approve_band_id'])) {
    $band_id = $_GET['approve_band_id'];

    try {
        // Approve the band
        $approve_query = $pdo->prepare("UPDATE band_table SET status = 'approved' WHERE band_id = :band_id");
        $approve_query->execute(['band_id' => $band_id]);

        // Update all pending bookings for the approved band
        $update_bookings_query = $pdo->prepare("
            UPDATE bookings 
            SET status = 'approved' 
            WHERE band_id = :band_id AND status = 'pending'
        ");
        $update_bookings_query->execute(['band_id' => $band_id]);

        $message = "Band approved and related bookings updated successfully.";

        // Refresh the bookings after update
        $bookings_query->execute(['user_id' => $user_id]);
        $bookings = $bookings_query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Failed to approve band: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Band Booking</title>
    <style>
        /* Body Styling */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #4a90e2, #50e3c2);
            margin: 0;
            padding: 0;
            color: #444;
        }

        /* Dashboard Container */
        .dashboard {
            max-width: 800px;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #333;
            text-align: center;
        }

        p {
            font-size: 16px;
            line-height: 1.5;
            margin: 10px 0;
            text-align: center;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background-color: #4a90e2;
            color: #ffffff;
            font-size: 16px;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Status Styling */
        .status-pending {
            color: #e67e22;
            font-weight: bold;
        }

        .status-approved {
            color: #27ae60;
            font-weight: bold;
        }

        .status-declined {
            color: #e74c3c;
            font-weight: bold;
        }

        .status-cancelled {
            color: #95a5a6;
            font-weight: bold;
        }

        /* Button Styling */
        .btn, button {
            display: inline-block;
            background-color: #4a90e2;
            color: #ffffff;
            padding: 10px 20px;
            margin: 5px 0;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn:hover, button:hover {
            background-color: #3b7dc4;
        }

        button:active {
            transform: scale(0.95);
        }

        .edit-button {
            background-color: #27ae60;
        }

        .edit-button:hover {
            background-color: #1e8c4f;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            table, th, td {
                font-size: 12px;
            }

            .dashboard {
                padding: 20px;
            }

            .btn, button {
                font-size: 12px;
                padding: 8px 16px;
            }
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

    <?php if (isset($message)): ?>
        <p style="color: #27ae60; font-weight: bold;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h2>Your Bookings</h2>
    <?php if (count($bookings) > 0): ?>
        <table>
            <tr>
                <th>Band</th>
                <th>Date</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking['band_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($booking['date']); ?></td>
                    <td><?php echo htmlspecialchars($booking['venue'] ?? 'N/A'); ?></td>
                    <td>
                        <span class="status-<?php echo htmlspecialchars($booking['status']); ?>">
                            <?php echo ucfirst(htmlspecialchars($booking['status'])); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($booking['status'] === 'pending'): ?>
                            <form method="POST" action="">
                                <input type="hidden" name="cancel_booking_id" value="<?php echo htmlspecialchars($booking['booking_id']); ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel Booking</button>
                            </form>
                        <?php else: ?>
                            <span>No action available</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>You have no bookings yet.</p>
    <?php endif; ?>

    <div class="button-container">
        <form action="edituserprofile.php" method="GET">
            <button type="submit" class="edit-button">Edit Profile</button>
        </form>
        <a href="dashboard.php" class="btn">Return to Your Profile</a>
    </div>
</div>
</body>
</html>

