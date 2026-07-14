<?php
session_start();
include 'connection.php';

// Get the band ID from the query parameter
if (isset($_GET['band_id'])) {
    $band_id = $_GET['band_id'];

    // Retrieve band details for display
    $stmt = $pdo->prepare("SELECT * FROM band_table WHERE band_id = ?");
    $stmt->execute([$band_id]);
    $band = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$band) {
        echo "Band not found.";
        exit();
    }

    // Retrieve all bookings for the specified band
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE band_id = ? ORDER BY date ASC, time ASC");
    $stmt->execute([$band_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "No band selected.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedules for <?php echo htmlspecialchars($band['band_name']); ?></title>
    <style>
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2, p {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .no-bookings {
            text-align: center;
            margin-top: 20px;
            font-size: 1.2em;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Schedules for <?php echo htmlspecialchars($band['band_name']); ?></h1>
        <p>Genre: <?php echo htmlspecialchars($band['genre']); ?></p>

        <?php if (count($bookings) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Venue</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Additional Info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['venue']); ?></td>
                            <td><?php echo htmlspecialchars($booking['date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['time']); ?></td>
                            <td><?php echo htmlspecialchars($booking['additional_info']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-bookings">No upcoming schedules for this band.</p>
        <?php endif; ?>
    </div>
</body>
</html>
