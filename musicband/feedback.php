<?php
session_start();
include 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $band_id = $_POST['band_id'];
    $feedback = trim($_POST['feedback']);
    $feedback_type = $_POST['feedback_type']; // Collect feedback type (complaint or general)

    if (!empty($feedback)) {
        try {
            // Insert feedback into the database
            $stmt = $pdo->prepare("INSERT INTO feedback (user_id, band_id, feedback, created_at, type) VALUES (?, ?, ?, NOW(), ?)");
            $stmt->execute([$user_id, $band_id, $feedback, $feedback_type]);
            $message = "Your feedback has been submitted successfully!";
        } catch (PDOException $e) {
            $message = "Failed to submit feedback: " . $e->getMessage();
        }
    } else {
        $message = "Feedback cannot be empty.";
    }
}

// Fetch available bands for the dropdown
try {
    $bands = $pdo->query("SELECT band_id, band_name FROM band_table WHERE status = 1")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Failed to fetch bands: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f9fa;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }
        select, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back-btn {
            display: block;
            margin: 20px auto;
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            padding: 10px 20px;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .back-btn:hover {
            background-color: #218838;
        }
        p.message {
            text-align: center;
            color: green;
            font-weight: bold;
        }
        p.error {
            text-align: center;
            color: red;
            font-weight: bold;
        }
        .admin-reply {
            margin-top: 20px;
            background-color: #e9ecef;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .admin-reply p {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Send Feedback</h1>

    <?php if (isset($message)): ?>
        <p class="<?php echo isset($feedback) && !empty($feedback) ? 'message' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <!-- Display Admin's Reply if the feedback was a complaint -->
    <?php
    if (isset($user_id) && isset($band_id)) {
        // Fetch feedback and check if it's a complaint
        try {
            $stmt = $pdo->prepare("SELECT feedback_id, feedback, type FROM feedback WHERE user_id = ? AND band_id = ?");
            $stmt->execute([$user_id, $band_id]);
            $user_feedback = $stmt->fetch(PDO::FETCH_ASSOC);

            // If the feedback type is a complaint, fetch the admin's reply
            if ($user_feedback && $user_feedback['type'] === 'complaint') {
                $stmt = $pdo->prepare("SELECT reply, replied_at FROM admin_replies WHERE feedback_id = ?");
                $stmt->execute([$user_feedback['feedback_id']]);
                $admin_reply = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            die("Failed to fetch feedback: " . $e->getMessage());
        }

        // Display the admin's reply if available
        if (isset($admin_reply)): ?>
            <div class="admin-reply">
                <p>Admin's Reply:</p>
                <p><?php echo nl2br(htmlspecialchars($admin_reply['reply'])); ?></p>
                <p><small>Replied on: <?php echo htmlspecialchars($admin_reply['replied_at']); ?></small></p>
            </div>
        <?php else: ?>
            <p>No admin reply yet for your complaint.</p>
        <?php endif;
    }
    ?>

    <!-- Feedback Form -->
    <form action="feedback.php" method="POST">
        <label for="band_id">Select Band:</label>
        <select name="band_id" id="band_id" required>
            <option value="">-- Choose a Band --</option>
            <?php foreach ($bands as $band): ?>
                <option value="<?php echo htmlspecialchars($band['band_id']); ?>">
                    <?php echo htmlspecialchars($band['band_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="feedback_type">Feedback Type:</label>
        <select name="feedback_type" id="feedback_type" required>
            <option value="general">General Feedback</option>
            <option value="complaint">Complaint</option>
        </select>

        <label for="feedback">Your Feedback:</label>
        <textarea name="feedback" id="feedback" rows="4" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>

    <!-- Go back to dashboard button -->
    <button class="back-btn" onclick="window.location.href='dashboard.php';">Go Back to Dashboard</button>
</body>
</html>
