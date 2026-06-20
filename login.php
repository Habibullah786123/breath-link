<?php

require 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate input
    if (empty($email) || empty($password)) {
        echo "<script>alert('Email and password are required.'); window.location.href='admin-login.php';</script>";
        exit;
    }

    // Prepare and execute the SQL statement
    $stmt = $conn->prepare("SELECT * FROM hospital_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['hospital_id'] = $user['hospital_id'];
            header("Location: dashboard.php"); // Redirect to dashboard
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that email.";
    }
}