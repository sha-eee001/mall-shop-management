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
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4a90e2, #50e3c2);
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .toggle-password {
            cursor: pointer;
            color: #3498db;
        }
    </style>
    <script>
        function togglePassword(fieldId, toggleId) {
            const passwordField = document.getElementById(fieldId);
            const toggleText = document.getElementById(toggleId);
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleText.textContent = "Hide";
            } else {
                passwordField.type = "password";
                toggleText.textContent = "Show";
            }
        }
    </script>
</head>
<body>

<div class="container">
    <h1>Change Password</h1>

    <!-- Display messages -->
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php elseif ($passwordUpdated): ?>
        <p style="color: green;">Password updated successfully!</p>
    <?php endif; ?>

    <!-- Change Password Form -->
    <form method="POST">
        <div class="form-group">
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>
            <span id="toggleCurrentPassword" class="toggle-password" onclick="togglePassword('current_password', 'toggleCurrentPassword')">Show</span>
        </div>

        <div class="form-group">
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>
            <span id="toggleNewPassword" class="toggle-password" onclick="togglePassword('new_password', 'toggleNewPassword')">Show</span>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <span id="toggleConfirmPassword" class="toggle-password" onclick="togglePassword('confirm_password', 'toggleConfirmPassword')">Show</span>
        </div>

        <button type="submit" name="change_password" class="btn">Change Password</button>
    </form>
</div>

</body>
</html>
