<?php
// MySQL
$servername = "localhost";
$username = "root";        // XAMPP default
$password = "";            // XAMPP default
$dbname = "guvitask";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("MySQL Connection failed: " . $conn->connect_error);
}

// MongoDB
require_once __DIR__ . '/../vendor/autoload.php';
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$mongoDB = $mongoClient->GUVItask;

// Redis
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
?>
