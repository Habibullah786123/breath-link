<?php

require 'db.php';
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

header('Content-Type: application/json');

$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['error' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['error' => 'Invalid email address.']);
    exit;
}

$sql = "INSERT INTO contact (name, email, message, dateTime) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

$stmt->bind_param('sss', $name, $email, $message);
if ($stmt->execute()) {
    echo json_encode(['success' => 'Your message has been sent successfully.']);
} else {
    echo json_encode(['error' => 'Failed to send message: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
exit;