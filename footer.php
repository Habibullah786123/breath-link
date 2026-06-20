<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <!-- Footer -->
    <footer class="bg-blue-700 text-white py-8 px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h4 class="font-semibold text-lg mb-2">BreathLink</h4>
                <p>Connecting patients to life-saving ventilators, faster and smarter.</p>
            </div>
            <div>
                <h4 class="font-semibold text-lg mb-2">Quick Links</h4>
                <ul>
                    <li><a href="find_vent.php" class="hover:underline">Find</a></li>
                    <li><a href="about.php" class="hover:underline">About</a></li>
                    <li><a href="contact.php" class="hover:underline">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-lg mb-2">Contact</h4>
                <p><i class="fas fa-envelope mr-2"></i> info@breathlink.pk</p>
                <p><i class="fas fa-phone mr-2"></i> +92-333-1234567</p>
            </div>
        </div>
        <div class="text-center text-sm mt-6 border-t border-blue-600 pt-4">
            &copy; 2025 BreathLink. All rights reserved.
        </div>
    </footer>
</body>

</html>