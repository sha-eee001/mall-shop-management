
<?php
$host = 'localhost'; // Change if your database is hosted elsewhere
$dbname = 'music_band'; // Replace with your actual database name
$username = 'root'; // Your database username
$password = ''; // Your database password

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If the connection fails, catch the exception and display an error message
    die('Database connection failed: ' . $e->getMessage());
}
?>

