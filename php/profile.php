<?php
$data = json_decode(file_get_contents("php://input"), true);
$token = $data['token'] ?? '';

if (!$token) {
    echo json_encode(['status' => 'error', 'message' => 'No token provided']);
    exit;
}

$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
$userId = $redis->get($token);

if (!$userId) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired session']);
    exit;
}

require 'vendor/autoload.php';
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$collection = $mongoClient->guvitask->profiles;

$user = $collection->findOne(['user_id' => (int)$userId]);

if ($user) {
    echo json_encode([
        'status' => 'success',
        'data' => [
            'name' => $user['name'] ?? '',
            'email' => $user['email'] ?? '',
            'otherinfo' => $user['otherinfo'] ?? ''
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Profile not found']);
}
?>
