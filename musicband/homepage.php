<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database configuration
include('connection.php');

// Fetch bands from the database
try {
    $bands_query = $pdo->prepare("SELECT * FROM band_table WHERE status = 'available'");
    $bands_query->execute();
    $bands = $bands_query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Failed to fetch bands: " . $e->getMessage());
}

// Handle booking requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    $band_id = $_POST['band_id'];
    $booking_date = $_POST['booking_date'];

    // Insert booking into the database
    try {
        $booking_query = $pdo->prepare("INSERT INTO bookings (user_id, band_id, booking_date, status) VALUES (:user_id, :band_id, :booking_date, 'pending')");
        $booking_query->execute([
            'user_id' => $_SESSION['user_id'],
            'band_id' => $band_id,
            'booking_date' => $booking_date,
        ]);

        echo "Booking request submitted successfully!";
    } catch (PDOException $e) {
        die("Failed to book band: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Band</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        .band {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .book-button {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .book-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Available Bands</h1>
    
    <?php foreach ($bands as $band): ?>
        <div class="band">
            <h2><?php echo htmlspecialchars($band['band_name']); ?></h2>
            <p><?php echo htmlspecialchars($band['description']); ?></p>
            <p>Location: <?php echo htmlspecialchars($band['location']); ?></p>
            <form method="POST">
                <input type="hidden" name="band_id" value="<?php echo $band['band_id']; ?>">
                <label for="booking_date">Choose a date:</label>
                <input type="date" name="booking_date" required>
                <button type="submit" name="book" class="book-button">Book This Band</button>
            </form>
        </div>
    <?php endforeach; ?>
    
    <a href="dashboard
    
    
    .php">Back to Dashboard</a>
</div>

</body>
</html>
