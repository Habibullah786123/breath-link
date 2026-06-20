<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - BreathLink</title>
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

    <!-- Contact Form Section -->
    <section
        class="min-h-screen bg-gradient-to-br from-blue-50 to-white flex items-center justify-center px-4 py-16 font-['Roboto_Slab']">
        <div class="bg-white/70 shadow-2xl rounded-3xl overflow-hidden grid lg:grid-cols-2 max-w-6xl w-full">

            <!-- Left Panel -->
            <div
                class="bg-gradient-to-br from-blue-700 to-teal-600 text-white p-10 flex flex-col justify-center space-y-6">
                <h2 class="text-4xl lg:text-5xl font-bold font-['Cinzel'] leading-tight">
                    Let's Talk!
                </h2>
                <p class="text-lg opacity-90">
                    We'd love to hear from you. Whether you have a question or just want to say hi, feel free to reach
                    out.
                </p>
                <div class="space-y-3 text-sm text-blue-100">
                    <p><strong>Email:</strong> info@breathlink.pk</p>
                    <p><strong>Phone:</strong> +92-333-1234567</p>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="p-10 lg:p-14">
                <!-- Success Message Container -->
                <div id="successMessage"
                    class="hidden mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    <strong class="font-bold">Thank you! </strong>
                    <span class="block sm:inline">Your message has been sent successfully.</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                        <i class="fas fa-check"></i>
                    </span>
                </div>

                <!-- Error Message Container -->
                <div id="errorMessage"
                    class="hidden mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                    role="alert">
                    <strong class="font-bold">Please check your form! </strong>
                    <span id="errorText" class="block sm:inline">All fields are required.</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </span>
                </div>

                <form id="contactForm" method="POST" class="space-y-6">
                    <div>
                        <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required
                            class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    </div>

                    <div>
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required
                            class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    </div>

                    <div>
                        <label for="message" class="block text-gray-700 font-semibold mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="5" required
                            class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 transition resize-none"></textarea>
                    </div>

                    <div>
                        <button type="submit" id="submitButton"
                            class="bg-gradient-to-r from-teal-500 to-blue-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 w-full cursor-pointer">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="js/script.js"></script>

</body>

</html>