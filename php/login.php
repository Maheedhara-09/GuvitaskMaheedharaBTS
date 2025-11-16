<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $hashedPassword);

if ($stmt->num_rows > 0) {
    $stmt->fetch();
    if (password_verify($password, $hashedPassword)) {
        $token = bin2hex(random_bytes(16));
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        $redis->setex($token, 3600, $id);

        echo json_encode(['status' => 'success', 'token' => $token]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
}

$stmt->close();
$conn->close();
?>
    