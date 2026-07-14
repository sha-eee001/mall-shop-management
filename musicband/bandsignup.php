<?php
session_start();
$error_message = '';
include "connection.php"; // Make sure this file establishes a PDO connection

if (isset($_POST['register'])) {
    $band_name = htmlspecialchars($_POST['band_name']);
    $genre = htmlspecialchars($_POST['genre']);
    $members = intval($_POST['members']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $setlist = htmlspecialchars($_POST['setlist']);
    $performance_fee = floatval($_POST['performance_fee']);

    // Image upload handling
    $image = $_FILES['profile_picture']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    if (isset($_POST["register"])) {
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Allow certain file formats
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "Only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk && move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
        // Insert band details with image path using PDO
        $sql = "INSERT INTO band_table (band_name, genre, members, email, password, setlist, performance_fee, profile_picture) VALUES (:band_name, :genre, :members, :email, :password, :setlist, :performance_fee, :profile_picture)";
        
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':band_name', $band_name);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':members', $members, PDO::PARAM_INT);
        $stmt->bindParam(':email', $email);
        // Use password_hash() for storing passwords securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':setlist', $setlist);
        $stmt->bindParam(':performance_fee', $performance_fee);
        $stmt->bindParam(':profile_picture', $target_file);

        if ($stmt->execute()) {
            // Redirect to the login page after successful registration
            header("Location: login.php"); // Change this to your actual login page URL
            exit(); // Stop further execution of the script
        } else {
            echo "Error: " . $stmt->errorInfo()[2]; // Get detailed error information
        }
    } else {
        echo "Sorry, your file was not uploaded.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Band Registration</title>
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styles */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b); /* Gradient background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        /* Form Container */
        form {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            text-align: center;
            transition: transform 0.3s ease;
        }

        form:hover {
            transform: scale(1.02);
        }

        /* Form Title */
        h1 {
            text-align: right;
            font-size: 2em;
            color: #444;
            margin-bottom: 20px;
        }

        /* Label Styles */
        label {
            display: block;
            font-size: 0.9em;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
            text-align: left;
        }

        /* Input Fields */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus {
            border-color: #ff7e5f;
            outline: none;
        }

        /* Submit Button */
        input[type="submit"] {
            background-color: #ff7e5f;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #feb47b;
        }

        /* Responsive adjustments */
        @media (max-width: 500px) {
            form {
                padding: 20px;
            }

            h1 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <h1>Band Registration</h1>
    <form action="bandsignup.php" method="POST" enctype="multipart/form-data">
        <label for="band_name">Band Name:</label>
        <input type="text" id="band_name" name="band_name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <label for="genre">Genre:</label>
        <input type="text" id="genre" name="genre" required><br>

        <label for="members">Number of Members:</label>
        <input type="number" id="members" name="members" min="1" required><br>

        <label for="setlist">Setlist:</label>
        <input type="text" id="setlist" name="setlist" required><br>

        <label for="performance_fee">Performance Fee:</label>
        <input type="number" id="performance_fee" name="performance_fee" step="0.01" required><br>

        <label for="profile_picture">Profile Picture:</label>
        <input type="file" id="profile_picture" name="profile_picture" required><br>

        <input type="submit" name="register" value="Register Band">
    </form>
</body>
</html>
