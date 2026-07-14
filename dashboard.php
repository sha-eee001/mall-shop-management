<?php
// Check if a session is already active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit();
}

// Retrieve user details if necessary
include 'connection.php';
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch band details for the slider
$bands_query = $pdo->query("SELECT band_name, profile_picture FROM band_table WHERE status = 'approved' LIMIT 10");
$bands = $bands_query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css">
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styling */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #4a90e2, #50e3c2);
            color: #333;
        }

        /* Main container */
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Navbar styling */
        .navbar {
            display: flex;
            justify-content: flex-start;
            background-color: #2c3e50;
            padding: 5px 15px;
            color: white;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            font-size: 1.2em;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        /* Header styling */
        .header {
            padding: 15px 0;
            text-align: center;
        }

        .header h1 {
            font-size: 2em;
            color: #333;
        }

        /* Slider container styling */
        .slider-container {
            margin-top: 20px;
            text-align: center;
        }

        .slider-container h2 {
            font-size: 1.5em;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .slider {
            margin: 0 auto;
        }

        .slider img {
            width: 100%;
            max-height: 300px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .slider h3 {
            margin-top: 10px;
            font-size: 1.2em;
            color: #333;
        }

        /* Slick carousel customization */
        .slick-prev, .slick-next {
            color: #2c3e50;
            z-index: 10;
        }

        .slick-dots li button:before {
            color: #4a90e2;
        }

        .slick-dots li.slick-active button:before {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="bandlisting.php">Band Listing</a>
        <a href="userprofile.php">My bookings</a>
        <a href="feedback.php">Feedback</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
        </div>

        <div class="slider-container">
    <h2>Featured Bands</h2>
    <div class="slider">
        <?php if (!empty($bands)): ?>
            <?php foreach ($bands as $band): ?>
                <div class="slider-item">
                    <?php 
                    // Check if the profile picture exists, otherwise use a fallback image
                    $profile_picture = !empty($band['profile_picture']) ? 'uploads/' . $band['profile_picture'] : 'uploads/default.jpg'; 
                    ?>
                    <img src="<?php echo htmlspecialchars($profile_picture); ?>" 
                         alt="<?php echo htmlspecialchars($band['band_name']); ?>" class="slider-image">
                    <div class="band-details">
                        <h3><?php echo htmlspecialchars($band['band_name']); ?></h3>
                        <!-- <p><?php echo htmlspecialchars($band['genre']); ?></p> -->
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No bands available at the moment.</p>
        <?php endif; ?>
    </div>
</div>


<!-- Include Slick CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>

<!-- Link the Custom CSS -->
<link rel="stylesheet" type="text/css" href="style.css">

<!-- Include jQuery and Slick JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

<!-- Slick Slider Initialization -->
<script>
    $(document).ready(function() {
        $('.slider').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            adaptiveHeight: true,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: true
        });
    });
</script>


</body> 
</html>
