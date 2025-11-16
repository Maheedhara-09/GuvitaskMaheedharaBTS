<?php
require_once __DIR__ . '/vendor/autoload.php';
$mongoUri = "mongodb://127.0.0.1:27017";
$mongoDbName = "guvi_profiles";
try {
    $mongoClient = new MongoDB\Client($mongoUri);
    $mongoDb = $mongoClient->selectDatabase($mongoDbName);
} catch (Exception $e) {
    $mongoClient = null;
    $mongoDb = null;
}
?>
