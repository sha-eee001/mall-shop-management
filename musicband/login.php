<?php
session_start();
$error_message = ''; // Initialize an empty variable for login error
include "connection.php"; // Ensure this file contains a valid PDO connection setup

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the login attempt is for an admin
    if ($email === 'admin@example.com' && $password === 'adminpass') { // Hardcoded admin email & pass
        $_SESSION['role'] = 'admin'; // Set session role for admin
        header("Location: admin.php"); // Redirect to admin dashboard
        exit();
    } else {
        // Check user credentials from the database using PDO
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['role'] = 'user';
                $_SESSION['user_id'] = $user['user_id'];
                
                // Debugging output
                echo "Session user_id set: " . $_SESSION['user_id'];
                header("Location: dashboard.php");
                exit();
            } else {
                // If login fails, store the error message
                $_SESSION['login_error'] = "Email and Password do not match.";
                // Redirect to avoid resubmission on refresh
                header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
                exit();
            }
        } catch (PDOException $e) {
            // Handle the error appropriately
            $_SESSION['login_error'] = "An error occurred. Please try again later.";
            header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
            exit();
        }
    }
}

// Check if there's an error message in the session
if (isset($_SESSION['login_error'])) {
    // Place the error message inside this variable
    $error_message = $_SESSION['login_error'];
    // Clear the error message from the session
    unset($_SESSION['login_error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        .error-message {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
        /* Reset some default styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body styling */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #6a11cb, #2575fc); /* Background gradient */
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
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1em;
    transition: border-color 0.3s ease;
}

input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #6a11cb;
    outline: none;
}

/* Login button */
button[type="submit"] {
    background-color: #6a11cb;
    color: white;
    font-size: 1em;
    padding: 12px;
    width: 100%;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #2575fc;
}

/* Error message styling */
.error-message {
    color: #e74c3c; /* Red for error */
    font-size: 0.9em;
    margin-top: 10px;
}

/* Sign up link */
p {
    margin-top: 20px;
    font-size: 0.9em;
    color: #666;
}

p a {
    color: #6a11cb;
    text-decoration: none;
    font-weight: bold;
}

p a:hover {
    text-decoration: underline;
}

/* Band login button */
.band-login {
    background-color: #4CAF50; /* Green color for the band login button */
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-top: 15px; /* Add some space above the button */
}

.band-login:hover {
    background-color: #45a049; /* Darker green on hover */
}

    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>Login</h2>
            </div>
            <form id="login-form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                <input type="email" id="login-email" name="email" placeholder="Email" required>
                <input type="password" id="login-password" name="password" placeholder="Password" required>
                <button type="submit" name="submit">Login</button>

                <div class="error-message">
                    <!-- Login error message is displayed inside the form -->
                    <?php echo $error_message ? htmlspecialchars($error_message) : ''; ?>
                </div>
            </form>
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
            <!-- Band login button -->
            <form action="band_login.php" method="get">
                <button type="submit" class="band-login">Band Login</button>
            </form>
        </div>
    </div>
</body>
</html>


