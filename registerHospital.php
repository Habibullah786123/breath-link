<?php

require 'includes/db.php';

$name = $_POST['name'];
$address = $_POST['address'];
$city = $_POST['city'];
$contact = $_POST['contact'];
$total = $_POST['total_ventilators'];
$email = $_POST['email'];
$password = $_POST['password'];

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt1 = $conn->prepare("INSERT INTO hospitals (name, address, city, contact_number, total_ventilators, available_ventilators, last_updated) VALUES (?, ?, ?, ?, ?, ?, NOW())");
$available = $total;
$stmt1->bind_param("ssssii", $name, $address, $city, $contact, $total, $available);
$stmt1->execute();

$hospital_id = $conn->insert_id;

$stmt2 = $conn->prepare("INSERT INTO hospital_users (hospital_id, email, password) VALUES (?, ?, ?)");
$stmt2->bind_param("iss", $hospital_id, $email, $hashed_password);
$stmt2->execute();

echo "<script>alert('Hospital registered successfully!'); window.location.href='admin-login.php';</script>";