<?php

require 'includes/db.php';
session_start();

if (isset($_SESSION['hospital_id'])) {
    header('Location: dashboard.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <?php
    include 'navbar.php';
    ?>

    <div class="max-w-4xl mx-auto my-12 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-4xl font-bold text-center text-blue-700 mb-10">
            <i class="fas fa-hospital-symbol mr-2 text-blue-600"></i>
            Register Your Hospital
        </h2>

        <form action="registerHospital.php" method="POST" class="grid md:grid-cols-2 gap-6">

            <!-- Hospital Name -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-user-md"></i>
                </span>
                <input type="text" name="name" placeholder="Hospital Name" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Hospital Name
                </label>
            </div>

            <!-- Address -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <input type="text" name="address" placeholder="Address" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Address
                </label>
            </div>

            <!-- City -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-city"></i>
                </span>
                <input type="text" name="city" placeholder="City" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    City
                </label>
            </div>

            <!-- Contact -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-phone"></i>
                </span>
                <input type="text" name="contact" placeholder="Contact Number" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Contact Number
                </label>
            </div>

            <!-- Total Ventilators -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-procedures"></i>
                </span>
                <input type="number" name="total_ventilators" placeholder="Total Ventilators" required min="1"
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Total Ventilators
                </label>
            </div>

            <!-- Email -->
            <div class="relative">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" name="email" placeholder="Email" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Admin Email
                </label>
            </div>

            <!-- Password -->
            <div class="relative md:col-span-2">
                <span class="absolute left-3 top-4 text-blue-500">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" placeholder="Set Password" required
                    class="peer w-full pl-10 pt-5 pb-2 pr-4 border border-gray-300 rounded-md placeholder-transparent focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
                <label
                    class="pointer-events-none absolute left-10 top-2 text-sm text-gray-500 transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600">
                    Set Password
                </label>
            </div>

            <!-- Submit -->
            <div class="md:col-span-2">
                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-md shadow hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-paper-plane mr-2"></i> Register Hospital
                </button>
            </div>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already registered?
            <a href="admin-login.php" class="text-blue-600 hover:underline">
                Login here <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </p>
    </div>


    <?php
    include 'footer.php';

    ?>
</body>

</html>