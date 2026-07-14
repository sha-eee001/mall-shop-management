<?php
session_start();
include("connection.php");

// Check database connection
if ($pdo === null) {
    die('Database connection failed.');
}

// Initialize variables for bookings, bands, and users
$booking_table = [];
$band_table = [];
$user_table = [];

// Fetch bookings, bands, and users with error handling
try {
    // Fetch bookings with band and user info
    $bookings_query = $pdo->prepare("
        SELECT b.*, u.username AS clientname, bt.band_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.user_id 
        JOIN band_table bt ON b.band_id = bt.band_id 
        ORDER BY b.date DESC
    ");
    $bookings_query->execute();
    $booking_table = $bookings_query->fetchAll(PDO::FETCH_ASSOC);

    // Fetch bands ordered by band_id
    $bands_query = $pdo->prepare("SELECT * FROM band_table ORDER BY band_id DESC");
    $bands_query->execute();
    $band_table = $bands_query->fetchAll(PDO::FETCH_ASSOC);

    // Fetch users ordered by user_id
    $users_query = $pdo->prepare("SELECT * FROM users ORDER BY user_id DESC");
    $users_query->execute();
    $user_table = $users_query->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die('Query execution failed: ' . $e->getMessage());
}

// Handle delete action for bookings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $booking_id = $_POST['delete_booking_id'];
    try {
        $delete_query = $pdo->prepare("DELETE FROM bookings WHERE booking_id = :booking_id");
        $delete_query->execute(['booking_id' => $booking_id]);
        header("Location: admin.php");
        exit;
    } catch (PDOException $e) {
        echo "Failed to delete booking: " . $e->getMessage();
    }
}

// Handle actions for bands and users
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle band actions
    if (isset($_POST['action']) && isset($_POST['band_id'])) {
        $band_id = $_POST['band_id'];
        $action = $_POST['action'];

        try {
            if ($action === 'approve') {
                $pdo->prepare("UPDATE band_table SET approved = 1 WHERE band_id = :band_id")
                    ->execute(['band_id' => $band_id]);
            } elseif ($action === 'disapprove') {
                $pdo->prepare("UPDATE band_table SET approved = 0 WHERE band_id = :band_id")
                    ->execute(['band_id' => $band_id]);
            } elseif ($action === 'activate') {
                $pdo->prepare("UPDATE band_table SET status = 1 WHERE band_id = :band_id")
                    ->execute(['band_id' => $band_id]);
            } elseif ($action === 'deactivate') {
                $pdo->prepare("UPDATE band_table SET status = 0 WHERE band_id = :band_id")
                    ->execute(['band_id' => $band_id]);
            }
            header("Location: admin.php");
            exit;
        } catch (PDOException $e) {
            echo "Failed to update band status: " . $e->getMessage();
        }
    }

    // Handle user actions
    if (isset($_POST['update_status']) && isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        $new_status = $_POST['new_status'];
        $active_status = ($new_status === 'active') ? 1 : 0;

        try {
            $pdo->prepare("UPDATE users SET active = :status WHERE user_id = :user_id")
                ->execute(['status' => $active_status, 'user_id' => $user_id]);
            header("Location: admin.php");
            exit;
        } catch (PDOException $e) {
            echo "Failed to update user status: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Bookings, Bands, and Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #343a40;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ced4da;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            margin: 4px;
        }
        input[type="submit"].disapprove {
            background-color: #dc3545;
        }
        input[type="submit"].deactivate {
            background-color: #ffc107;
        }

        .navbar {
            background-color: #343a40;
            color: white;
            display: flex;
            justify-content: space-between;
            padding: 10px 20px;
        }
        .navbar a, .navbar button {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            cursor: pointer;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
        }
        .navbar a:hover, .navbar button:hover {
            background-color: #0056b3;
        }

        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        /* Hide all sections by default */
        .section {
            display: none;
        }

        /* Background Image Styling */
        .background {
            background-image: url('C:\xampp\htdocs\musicband\uploads\music_image.jpg'); /* Replace with your music image */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 3em;
            text-align: center;
        }
    </style>
    <script>
        // Function to show selected section and hide others
        function showSection(sectionId) {
            // Hide all sections
            var sections = document.querySelectorAll('.section');
            sections.forEach(function(section) {
                section.style.display = 'none';
            });

            // Show the selected section
            var selectedSection = document.getElementById(sectionId);
            selectedSection.style.display = 'block';
        }

        // Initially show the "Manage Bookings" section
        window.onload = function() {
            showSection('manage_bookings');
            document.getElementById('background').style.display = 'none'; // Hide background after page load
        };
    </script>
</head>
<body>
    <!-- Initial Background with Music Theme -->
    <div id="background" class="background">
        <div>Welcome to the Admin Panel - Music Management</div>
    </div>

    <!-- Navigation Bar -->
    <div class="navbar">
    <div class="button-container">
        <button onclick="showSection('manage_bookings')">Manage Bookings</button>
        <button onclick="showSection('manage_bands')">Manage Bands</button>
        <button onclick="showSection('manage_users')">Manage Users</button>
        <a href="view_feedback.php">View Feedback</a>
        <form method="POST" action="logout.php" class="logout-form">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</div>



    <h1>Admin Panel</h1>

    <!-- Manage Bookings Section -->
    <div id="manage_bookings" class="section">
        <h2>Manage Bookings</h2>
        <table>
            <thead>
                <tr>
                    <th>Band Name</th>
                    <th>Booking Date</th>
                    <th>Client Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($booking_table as $booking): ?>
                    <tr>
                        <td><?= htmlspecialchars($booking['band_name']) ?></td>
                        <td><?= htmlspecialchars($booking['date']) ?></td>
                        <td><?= htmlspecialchars($booking['clientname']) ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="delete_booking_id" value="<?= $booking['booking_id'] ?>">
                                <input type="submit" value="Delete" class="disapprove" onclick="return confirm('Are you sure you want to delete this booking?');">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Manage Bands Section -->
    <div id="manage_bands" class="section">
        <h2>Manage Bands</h2>
        <table>
            <thead>
                <tr>
                    <th>Band Name</th>
                    <th>Approval Status</th>
                    <th>Active Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($band_table as $band): ?>
                    <tr>
                        <td><?= htmlspecialchars($band['band_name']) ?></td>
                        <td><?= $band['approved'] ? 'Approved' : 'Pending' ?></td>
                        <td><?= $band['status'] ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="band_id" value="<?= $band['band_id'] ?>">
                                <input type="submit" name="action" value="<?= $band['approved'] ? 'disapprove' : 'approve' ?>">
                                <input type="submit" name="action" value="<?= $band['status'] ? 'deactivate' : 'activate' ?>">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Manage Users Section -->
    <div id="manage_users" class="section">
        <h2>Manage Users</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Active Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($user_table as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= $user['active'] ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                <select name="new_status">
                                    <option value="active" <?= $user['active'] ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= !$user['active'] ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <input type="submit" name="update_status" value="Update">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
