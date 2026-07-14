<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit();
}

// Retrieve user details
include 'connection.php';
$user_id = $_SESSION['user_id'];

// Fetch current user data from the database
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Flag to check if profile is updated
$profileUpdated = false;
$passwordUpdated = false;
$error = "";

// Check if form is submitted to update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update the user's information in the database
    $updateStmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, phonenumber = ? WHERE user_id = ?");
    $updateStmt->execute([$username, $email, $phone, $user_id]);

    $profileUpdated = true;
}

// Check if form is submitted to change the password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify the current password
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $updatePasswordStmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $updatePasswordStmt->execute([$hashed_password, $user_id]);

            $passwordUpdated = true;
        } else {
            $error = "New password and confirm password do not match.";
        }
    } else {
        $error = "Current password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Profile</title>
    <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #333;
            padding: 20px;
            margin: 0;
        }

        h1, h2 {
            text-align: center;
            color: #fff;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .button-container {
            margin-top: 20px;
            text-align: center;
        }

        .success-message, .error-message {
            padding: 15px;
            color: white;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success-message {
            background-color: #27ae60;
        }

        .error-message {
            background-color: #e74c3c;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Your Profile</h1>

    <!-- Success or Error Messages -->
    <?php if ($profileUpdated): ?>
        <div class="success-message">Profile updated successfully!</div>
    <?php elseif ($passwordUpdated): ?>
        <div class="success-message">Password updated successfully!</div>
    <?php elseif (!empty($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Update Profile Form -->
    <form method="POST">
        <h2>Update Profile</h2>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phonenumber']); ?>" required>
        </div>
        <button type="submit" name="update" class="btn">Update Profile</button>
    </form>

    <!-- Change Password Form -->
    <form method="POST">
        <h2>Change Password</h2>
        <div class="form-group">
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>
        </div>
        <div class="form-group">
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" name="change_password" class="btn">Change Password</button>
    </form>

    <!-- Return to Dashboard Button -->
    <div class="button-container">
        <a href="dashboard.php" class="btn">Return to Dashboard</a>
    </div>
</div>

</body>
</html>
