<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
            text-align: center;
        }
        h1 {
            color: #28a745;
        }
        p {
            font-size: 1.2em;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 30px;
            display: inline-block;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>Booking Successful!</h1>
    <p>Your booking has been successfully placed. Thank you for choosing us!</p>
    
    <!-- Link to return to the user interface (e.g., dashboard or homepage) -->
    <a href="dashboard.php" class="btn">Return to Your profile</a>

</body>
</html>
