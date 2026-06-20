<?php

require 'includes/db.php';
session_start();

$hospital = $_SESSION['hospital_id'];
$available = $_POST['available'];

$query = "UPDATE hospitals SET available_ventilators = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $available, $hospital);
$stmt->execute();

header("Location: dashboard.php");