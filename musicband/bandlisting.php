<?php
include 'connection.php';

// Fetch all bands from the database
$sql = "SELECT * FROM band_table";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Bands</title>
    <style>
        /* General Styles */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #333; text-align: center; }
        h1 { margin-top: 20px; color: #444; }
        /* Band List Container */
        #band-list { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px; }
        /* Band Card Styling */
        .band-card { background-color: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); width: 300px; padding: 20px; text-align: center; transition: transform 0.2s ease-in-out; }
        .band-card:hover { transform: translateY(-5px); }
        .band-card img { width: 100%; height: auto; border-radius: 6px; margin-bottom: 15px; }
        /* Band Name and Genre */
        .band-card h2 { font-size: 1.5em; color: #333; margin: 10px 0; }
        .band-card p { font-size: 1em; color: #666; margin-bottom: 10px; }
        /* Buttons */
        .band-card button { background-color: #28a745; color: white; border: none; padding: 10px 20px; font-size: 1em; cursor: pointer; border-radius: 5px; transition: background-color 0.3s ease; }
        .band-card button:hover { background-color: #218838; }
        .schedule-button { background-color: #007bff; margin-top: 10px; }
        .schedule-button:hover { background-color: #0056b3; }
        /* Status Styles */
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Available Bands</h1>
    <div id="band-list">
        <?php
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="band-card">';

                // Process profile picture
                $profilePicture = htmlspecialchars($row["profile_picture"]);
                if (strpos($profilePicture, 'uploads/') === false) {
                    $profilePicture = 'uploads/' . $profilePicture;
                }
                $imagePathRelative = '/musicband/' . $profilePicture;
                $imagePathAbsolute = 'C:/xampp/htdocs/musicband/' . $profilePicture;

                // Display image or error message
                if (isset($row["profile_picture"]) && file_exists($imagePathAbsolute)) {
                    echo '<img src="' . $imagePathRelative . '" alt="' . htmlspecialchars($row["band_name"]) . '">';
                } else {
                    echo '<p>Image not found</p>';
                }

                // Band details
                echo '<h2>' . htmlspecialchars($row["band_name"]) . '</h2>';
                echo '<p>Genre: ' . htmlspecialchars($row["genre"]) . '</p>';
                echo '<p>Setlist: ' . htmlspecialchars($row["setlist"]) . '</p>';
                echo '<p>Members: ' . htmlspecialchars($row["members"]) . '</p>';
                echo '<p>Performance Fee: $' . htmlspecialchars($row["performance_fee"]) . '</p>';

                $status = $row["status"] ? 'active' : 'inactive';
                $statusClass = ($status === 'active') ? 'status-active' : 'status-inactive';
                echo '<p class="' . $statusClass . '">Status: ' . ucfirst($status) . '</p>';

                // Buttons
                echo '<button onclick="bookBand(' . $row["band_id"] . ', \'' . $status . '\')">Book Now</button>';
                echo '<button class="schedule-button" onclick="showSchedule(' . $row["band_id"] . ')">Show Schedule</button>';

                echo '</div>';
            }
        } else {
            echo "<p>No bands available</p>";
        }
        ?>
    </div>
    
    <script>
        function bookBand(bandId, status) {
            if (status === 'inactive') {
                alert('This band is not available for booking.');
            } else {
                window.location.href = `bookingpage.php?band_id=${bandId}`;
            }
        }

        function showSchedule(bandId) {
            // Redirect to a page that displays the band's schedule
            window.location.href = `band_schedules.php?band_id=${bandId}`;
        }
    </script>
</body>
</html>

