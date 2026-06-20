<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css">
    <title>Breath Link</title>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar -->
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="flex flex-col md:flex-row items-center justify-around bg-gradient-to-br from-blue-50 to-teal-100 py-16 px-6">
        <div class="text-center md:text-left space-y-6">
            <h2 class="text-4xl md:text-5xl font-bold text-blue-800 leading-tight">
                Nearest <span class="text-teal-600 font-black">Ventilator</span> Finder
            </h2>
            <p class="text-lg text-gray-600">
                Connect patients to life-saving ventilators instantly with real-time hospital data.
            </p>
            <a href="find_vent.php"
                class="inline-block mt-4 bg-teal-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-teal-700 transition">
                <i class="fas fa-search-location mr-2"></i> Find Now
            </a>
        </div>
        <div class="mt-8 md:mt-0">
            <img src="images/hero-section.jpg" alt="Hospital"
                class="w-full max-w-md mx-auto rounded-lg shadow-lg">
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white px-6">
        <div class="text-center mb-12">
            <h3 class="text-4xl font-bold text-blue-700">Key Features</h3>
            <p class="text-gray-600 font-semibold">How BreathLink can save lives</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-6xl mx-auto">
            <div class="bg-blue-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <i class="fas fa-map-marked-alt text-4xl text-blue-600 mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Nearby Hospital Finder</h4>
                <p>Shows hospitals closest to you with available ventilators.</p>
            </div>
            <div class="bg-teal-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <i class="fas fa-bell text-4xl text-teal-600 mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Live Alerts</h4>
                <p>Real-time updates on ventilator availability in emergencies.</p>
            </div>
            <div class="bg-teal-50 p-6 rounded-lg shadow hover:shadow-lg transition">
                <i class="fas fa-hospital-alt text-4xl text-gray-700 mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Verified Hospitals</h4>
                <p>Only approved hospitals with accurate and updated data.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-blue-50 py-20 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h3 class="text-4xl font-bold text-teal-700 mb-4">About BreathLink</h3>
            <p class="text-lg text-gray-700 font-bold">
                BreathLink is an emergency healthcare project built to solve the problem of ventilator unavailability
                during crises like COVID-19, asthma attacks, and more. It connects patients with the nearest hospitals
                having available ventilators — fast, simple, and life-saving.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white px-6 text-center">
        <div class="max-w-4xl mx-auto">
            <h3 class="text-4xl font-bold text-blue-700 mb-6">Stay Connected</h3>
            <p class="text-gray-600 mb-8 font-bold">Contact us or follow us for updates</p>
            <div class="flex justify-center space-x-6 text-blue-600 text-2xl">
                <a href="#"><i class="fab fa-facebook hover:text-blue-800"></i></a>
                <a href="#"><i class="fab fa-twitter hover:text-blue-800"></i></a>
                <a href="#"><i class="fab fa-linkedin hover:text-blue-800"></i></a>
                <a href="#"><i class="fas fa-envelope hover:text-blue-800"></i></a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>

</html>