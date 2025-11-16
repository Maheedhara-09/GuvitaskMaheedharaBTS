<?php
require 'vendor/autoload.php'; // Composer autoload

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->GUVItask;
    $collection = $db->profiles;

    // Insert test document
    $insertResult = $collection->insertOne(['name' => 'Test User', 'email' => 'test@example.com']);
    echo "Inserted with ID: " . $insertResult->getInsertedId() . PHP_EOL;

    // Fetch one document
    $document = $collection->findOne(['name' => 'Test User']);
    echo "Fetched Document: ";
    print_r($document);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
