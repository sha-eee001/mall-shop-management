<?php
session_start();
include 'connection.php';

// Hardcoded admin email
$admin_email = 'admin@example.com';

// Directly set session for the admin
$_SESSION['admin_email'] = $admin_email; // No login form, just set the admin session directly

// Check if the feedback ID is set for deletion
if (isset($_GET['delete_id'])) {
    $feedback_id = $_GET['delete_id'];
    
    // Delete the feedback from the database
    try {
        $query = "DELETE FROM feedback WHERE feedback_id = :feedback_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':feedback_id' => $feedback_id]);
        echo "Feedback deleted successfully.";
    } catch (PDOException $e) {
        die("Failed to delete feedback: " . $e->getMessage());
    }
}

// Check if the reply ID is set for deletion
if (isset($_GET['delete_reply_id'])) {
    $reply_id = $_GET['delete_reply_id'];
    
    // Delete the reply from the database
    try {
        $query = "DELETE FROM admin_replies WHERE reply_id = :reply_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':reply_id' => $reply_id]);
        echo "Reply deleted successfully.";
    } catch (PDOException $e) {
        die("Failed to delete reply: " . $e->getMessage());
    }
}

// Check if a reply is being submitted
if (isset($_POST['reply']) && isset($_POST['feedback_id'])) {
    $reply = $_POST['reply'];
    $feedback_id = $_POST['feedback_id'];

    // Insert the reply into the database
    try {
        $query = "INSERT INTO admin_replies (feedback_id, admin_email, reply) VALUES (:feedback_id, :admin_email, :reply)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':feedback_id' => $feedback_id, ':admin_email' => $admin_email, ':reply' => $reply]);
        echo "Reply sent successfully.";
    } catch (PDOException $e) {
        die("Failed to send reply: " . $e->getMessage());
    }
}

// Fetch feedback details from the database
try {
    $query = "
        SELECT 
            f.feedback_id, 
            u.username, 
            b.band_name, 
            f.feedback, 
            f.created_at, 
            f.type 
        FROM feedback f
        JOIN users u ON f.user_id = u.user_id
        JOIN band_table b ON f.band_id = b.band_id
        ORDER BY f.created_at DESC";
    $feedbacks = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Failed to fetch feedback: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto;
            background-color: #fff;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Feedback Received</h1>

        <?php if (empty($feedbacks)): ?>
            <p style="text-align: center; color: red;">No feedback available at the moment.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Band</th>
                        <th>Feedback</th>
                        <th>Type</th>
                        <th>Submitted On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $index => $feedback): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($feedback['username']); ?></td>
                            <td><?php echo htmlspecialchars($feedback['band_name']); ?></td>
                            <td><?php echo htmlspecialchars($feedback['feedback']); ?></td>
                            <td><?php echo htmlspecialchars($feedback['type']); ?></td>
                            <td><?php echo htmlspecialchars($feedback['created_at']); ?></td>
                            <td>
                                <!-- Delete Button -->
                                <a href="?delete_id=<?php echo $feedback['feedback_id']; ?>" class="button">Delete</a>

                                <!-- Reply Button (Only for Complaints) -->
                                <?php if ($feedback['type'] === 'complaint'): ?>
                                    <a href="#reply-form-<?php echo $feedback['feedback_id']; ?>" class="button">Reply</a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Reply Form (Only for Complaints) -->
                        <?php if ($feedback['type'] === 'complaint'): ?>
                            <tr id="reply-form-<?php echo $feedback['feedback_id']; ?>">
                                <td colspan="7">
                                    <form method="POST" action="">
                                        <input type="hidden" name="feedback_id" value="<?php echo $feedback['feedback_id']; ?>">
                                        <textarea name="reply" rows="4" cols="50" placeholder="Write your reply here..." required></textarea>
                                        <button type="submit" class="button">Send Reply</button>
                                    </form>
                                    <!-- Delete Reply Option -->
                                    <?php
                                    // Fetch the reply for the feedback
                                    $stmt = $pdo->prepare("SELECT reply_id FROM admin_replies WHERE feedback_id = ?");
                                    $stmt->execute([$feedback['feedback_id']]);
                                    $admin_reply = $stmt->fetch(PDO::FETCH_ASSOC);
                                    
                                    if ($admin_reply): ?>
                                        <a href="?delete_reply_id=<?php echo $admin_reply['reply_id']; ?>" class="button">Delete Reply</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- Go Back Button -->
        <a href="admin.php" class="button">Go Back to Admin Interface</a>
    </div>
</body>
</html>
