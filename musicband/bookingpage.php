<?php
session_start();
include 'connection.php';

// Get the band ID from the query parameter
if (isset($_GET['band_id'])) {
    $band_id = $_GET['band_id'];

    // Retrieve band details from the database for confirmation
    $stmt = $pdo->prepare("SELECT * FROM band_table WHERE band_id = ?");
    $stmt->execute([$band_id]);
    $band = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$band) {
        echo "Band not found.";
        exit();
    }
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
    <title>Book <?php echo htmlspecialchars($band['band_name']); ?></title>
    <style>
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2, p {
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"], input[type="date"], input[type="time"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1em;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
    <script>
        function validateForm() {
            const dateInput = document.getElementById('date');
            const selectedDate = new Date(dateInput.value);
            const today = new Date();
            
            // Set the time for today's date to 00:00:00 to avoid time issues
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                alert("Booking cannot be made for past dates.");
                return false;
            }
            return true;
        }

        // Automatically set the minimum date to today's date
        window.onload = function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').setAttribute('min', today);
        };
    </script>
</head>
<body>
    <div class="container">
        <h1>Book <?php echo htmlspecialchars($band['band_name']); ?></h1>
        <p>Genre: <?php echo htmlspecialchars($band['genre']); ?></p>

        <form action="process_booking.php" method="POST" onsubmit="return validateForm()">
            <input type="hidden" name="band_id" value="<?php echo $band_id; ?>">

            <div class="form-group">
                <label for="venue">Venue:</label>
                <input type="text" name="venue" id="venue" required value="<?php echo isset($_POST['venue']) ? htmlspecialchars($_POST['venue']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" name="date" id="date" required value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" name="time" id="time" required value="<?php echo isset($_POST['time']) ? htmlspecialchars($_POST['time']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="additional_info">Additional Information:</label>
                <textarea name="additional_info" id="additional_info" rows="4"><?php echo isset($_POST['additional_info']) ? htmlspecialchars($_POST['additional_info']) : ''; ?></textarea>
            </div>

            <button type="submit">Confirm Booking</button>
        </form>
    </div>
</body>
</html>

