<?php
session_start();
$error_message = ''; // Initialize an empty variable for login error
include "connection.php"; // Ensure this file contains a valid PDO connection setup

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phonenumber = $_POST['phonenumber'];

    // Check if the email already exists
    $emailCheckSql = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($emailCheckSql);
    $stmt->execute(['email' => $email]);
    $emailNum = $stmt->rowCount();

    // Check if the username already exists
    $usernameCheckSql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($usernameCheckSql);
    $stmt->execute(['username' => $username]);
    $usernameNum = $stmt->rowCount();

    // Validate phone number (country code +91 followed by 10 digits)
    $phonePattern = '/^\+91\d{10}$/'; // Match +91 followed by exactly 10 digits
    if (!preg_match($phonePattern, $phonenumber)) {
        $_SESSION['login_error'] = "Please enter a valid phone number with country code +91 followed by 10 digits.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    if ($emailNum > 0) {
        $_SESSION['login_error'] = "Email already exists";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif ($usernameNum > 0) {
        $_SESSION['login_error'] = "Username already exists";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        // Hash the password before storing it
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert new user if both email and username are unique
        $insert = "INSERT INTO users (username, email, password, first_name, last_name, phonenumber)
                   VALUES (:username, :email, :password, :first_name, :last_name, :phonenumber)";
        $stmt = $pdo->prepare($insert);
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'phonenumber' => $phonenumber
        ]);

        header("Location: login.php");
        exit();
    }
}

// Check if there's an error message in the session
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styling */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
        }

        /* Container for centering */
        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            width: 100%;
        }

        /* Form container styling */
        .form-container {
            background-color: #fff;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 0.6s ease;
        }

        /* Animation for form */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Header */
        .form-header h2 {
            font-size: 1.8em;
            color: #444;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* Input fields */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="tel"]:focus {
            border-color: #6a11cb;
            outline: none;
        }

        /* Sign Up button */
        button[type="submit"] {
            background-color: #6a11cb;
            color: white;
            font-size: 1em;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Error message styling */
        .error-message {
            color: red;
            font-size: 1.2em;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>Signup</h2>
            </div>
            <form id="signup-form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                <input type="text" id="username" name="username" placeholder="Username" required>
                <input type="email" id="email" name="email" placeholder="Email" required>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <input type="text" id="first_name" name="first_name" placeholder="First Name" required>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" required>
                <input type="tel" id="phonenumber" name="phonenumber" placeholder="Phone Number " required>
                <button type="submit" name="submit">Sign Up</button>
                <div class="error-message">
                    <!-- login error message is displayed inside the form -->
                    <?php echo $error_message ? htmlspecialchars($error_message) : ''; ?>
                </div>
            </form>
            <p>Already have an account? <a href="login.php">Login here</a></p>
            <a href="bandsignup.php" class="band-btn"><p>Signup as band</p></a>
        </div>
    </div>
</body>
</html>
