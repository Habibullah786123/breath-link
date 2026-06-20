<?php
require 'includes/db.php';

$query = "SELECT * FROM hospitals WHERE available_ventilators > 0 ORDER BY city ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Ventilator</title>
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

    <!-- Main Content -->
    <section class="py-12 px-6 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto">

            <!-- Heading and Search -->
            <h2 class="text-3xl font-bold text-blue-700 text-center mb-2">
                <i class="fas fa-lungs mr-2"></i>Available Ventilators
            </h2>
            <p class="text-gray-600 text-center mb-8">Browse hospitals with active ventilator support</p>

            <!-- City Search -->
            <div class="text-center mb-10">
                <input type="text" id="searchInput" placeholder="Search by city (e.g. Hyderabad)"
                    class="w-full max-w-md mx-auto p-3 border border-black rounded shadow focus:border-none focus:outline-none focus:ring-2 focus:ring-blue-400"
                    onkeyup="filterByCity()" />
            </div>

            <!-- Hospital Cards -->
            <div id="hospitalContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="hospital-card bg-white rounded-xl border-l-4 border-green-600 p-6 shadow-md hover:shadow-lg transition"
                        data-city="<?php echo strtolower($row['city']); ?>">
                        <h3 class="text-2xl font-semibold text-blue-800 mb-2">
                            <i class="fas fa-hospital-alt mr-2 text-blue-600"></i><?php echo $row['name']; ?>
                        </h3>

                        <div class="text-sm text-gray-600 space-y-2">
                            <p><i class="fas fa-map-marker-alt text-red-500 mr-2"></i> <strong>Location:</strong>
                                <?php echo $row['address']; ?>, <?php echo $row['city']; ?></p>
                            <p><i class="fas fa-phone text-green-600 mr-2"></i> <strong>Contact:</strong>
                                <?php echo $row['contact_number']; ?></p>
                            <p><i class="fas fa-briefcase-medical text-purple-600 mr-2"></i> <strong>Total
                                    Ventilators:</strong> <?php echo $row['total_ventilators']; ?></p>
                            <p><i class="fas fa-heartbeat text-pink-600 mr-2"></i> <strong>Available Ventilators:</strong>
                                <span class="text-green-700 font-bold"><?php echo $row['available_ventilators']; ?></span>
                            </p>
                            <p><i class="fas fa-clock text-gray-500 mr-2"></i> <strong>Last Updated:</strong>
                                <?php echo date("d M Y h:i A", strtotime($row['last_updated'])); ?></p>
                        </div>

                        <div class="mt-4 text-right">
                            <a href="tel:<?php echo $row['contact_number']; ?>"
                                class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm">
                                <i class="fas fa-phone mr-1"></i> Call Hospital
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="js/script.js"></script>

</body>

</html>