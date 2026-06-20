<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - BreathLink</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <!-- Navbar -->
    <?php include 'navbar.php'; ?>

    <!-- About Section -->
    <section class="py-12 px-4 bg-gradient-to-b from-blue-50 to-white">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2 h-[80vh] overflow-hidden rounded-xl">
                <img src="images/about-hero.jpg" alt="BreathLink Team"
                    class="w-full h-full object-cover shadow-lg transition-transform duration-300 hover:scale-105">
            </div>

            <div class="md:w-1/2">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-6 text-blue-900">About Us</h2>
                <p class="text-lg md:text-xl text-gray-700 mb-4 leading-relaxed">
                    At <span class="font-semibold text-blue-700">BreathLink</span>, we believe every breath matters. Our
                    platform is designed to connect patients, families, and healthcare providers with life-saving
                    ventilators—swiftly and seamlessly.
                </p>
                <p class="text-lg md:text-xl text-gray-700 mb-4 leading-relaxed">
                    Our mission is to <span class="font-semibold text-blue-700">streamline ventilator allocation</span>,
                    ensuring timely support for those in urgent need. We leverage technology, compassion, and
                    collaboration to make healthcare more accessible and responsive.
                </p>
                <ul class="list-disc pl-6 text-gray-700 mb-4 space-y-2">
                    <li>Real-time ventilator availability and booking</li>
                    <li>Verified hospital and supplier network</li>
                    <li>24/7 support for patients and caregivers</li>
                    <li>Secure, user-friendly interface for all devices</li>
                </ul>
                <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
                    Join us in our journey to save lives and bring hope to families. <span
                        class="font-semibold text-blue-700">BreathLink</span> is more than a service—it's a lifeline.
                </p>
                <a href="contact.php"
                    class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition duration-200">
                    Contact Us
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>

</html>