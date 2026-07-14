<?php
include 'connection.php';

if (isset($_GET['band_id'])) {
    $band_id = intval($_GET['band_id']);

    // Fetch band details
    $stmt = $conn->prepare("SELECT * FROM band_table WHERE band_id = ?");
    $stmt->bind_param("i", $band_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $band = $result->fetch_assoc();
    } else {
        echo "Band not found.";
        exit;
    }

    $stmt->close();
} else {
    echo "No band selected.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Band Details</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($band['band_name']); ?></h1>
    <img src="<?php echo htmlspecialchars($band['profile_picture']); ?>" alt="Profile Picture" width="200">
    <p><strong>Genre:</strong> <?php echo htmlspecialchars($band['genre']); ?></p>
    <p><strong>Members:</strong> <?php echo htmlspecialchars($band['members']); ?></p>
    <p><strong>Setlist:</strong> <?php echo htmlspecialchars($band['setlist']); ?></p>
    <p><strong>Performance Fee:</strong> $<?php echo htmlspecialchars($band['performance_fee']); ?></p>
    
    <!-- Book Now Button -->
    <form action="payment.php" method="GET">
        <input type="hidden" name="band_id" value="<?php echo $band['band_id']; ?>">
        <button type="submit">Book Now</button>
    </form>
</body>
</html>
