<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <!-- Navbar -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <!-- Logo -->
            <h1 class="text-2xl font-extrabold text-blue-700 flex items-center gap-2">
                <i class="fas fa-heartbeat text-red-500 text-3xl animate-pulse"></i>
                <span class="font-['Cinzel']">BreathLink</span>
            </h1>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-8 font-medium text-gray-700">
                <a href="index.php" class="flex items-center gap-1 hover:text-blue-600 transition">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="find_vent.php" class="flex items-center gap-1 hover:text-blue-600 transition">
                    <i class="fa-solid fa-magnifying-glass"></i> Find
                </a>
                <a href="about.php" class="flex items-center gap-1 hover:text-blue-600 transition">
                    <i class="fas fa-users"></i> About
                </a>
                <a href="contact.php" class="flex items-center gap-1 hover:text-blue-600 transition">
                    <i class="fas fa-envelope"></i> Contact
                </a>

                <!-- Button for Hospital Login -->
                <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                if (!isset($_SESSION['hospital_id'])) {
                    ?>
                    <a href="admin-login.php"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt"></i> Hospital Login
                    </a>
                    <?php
                } else {
                    ?>
                    <a href="dashboard.php"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-hospital"></i> Dashboard
                    </a>
                    <?php
                }
                ?>
            </nav>

            <!-- Mobile Toggle Icon -->
            <div class="md:hidden text-3xl text-blue-700 cursor-pointer" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu"
            class="md:hidden hidden bg-white shadow-xl rounded-xl mx-4 mt-4 p-5 space-y-5 animate-fade-down">

            <!-- Navigation Links -->
            <div class="space-y-3">
                <a href="index.php"
                    class="block text-gray-900 text-base font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-home mr-2 text-sm"></i> Home
                </a>
                <a href="find_vent.php"
                    class="block text-gray-900 text-base font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-cogs mr-2 text-sm"></i> Find
                </a>
                <a href="about.php"
                    class="block text-gray-900 text-base font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-users mr-2 text-sm"></i> About
                </a>
                <a href="contact.php"
                    class="block text-gray-900 text-base font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-envelope mr-2 text-sm"></i> Contact
                </a>
            </div>

            <!-- Divider -->
            <hr class="border-gray-200">

            <!-- Call to Action -->
            <?php if (!isset($_SESSION['hospital_id'])): ?>
                <a href="admin-login.php"
                    class="w-full block text-center bg-blue-600 text-white font-semibold px-4 py-3 rounded-lg hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-sign-in-alt mr-2"></i> Hospital Login
                </a>
            <?php else: ?>
                <a href="dashboard.php"
                    class="w-full block text-center bg-green-600 text-white font-semibold px-4 py-3 rounded-lg hover:bg-green-700 transition shadow-md">
                    <i class="fas fa-hospital mr-2"></i> Dashboard
                </a>
            <?php endif; ?>
        </div>

    </header>


    <!-- JavaScript for mobile menu -->
    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>

</html>