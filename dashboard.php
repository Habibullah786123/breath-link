<?php
require 'includes/db.php'; // Include database connection
require 'includes/auth.php'; // Include authentication check

// Fetch hospital details
$hospital_id = $_SESSION['hospital_id'];
$query = "SELECT * FROM hospitals WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $hospital_id);
$stmt->execute();
$result = $stmt->get_result();
$hospital = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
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

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg my-6 border border-gray-100">
        <h2 class="text-3xl font-bold text-blue-700 mb-6 flex items-center gap-2">
            <i class="fas fa-hospital-symbol text-blue-600"></i>
            Welcome, <?php echo htmlspecialchars($hospital['name']); ?>
        </h2>

        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                <p class="text-gray-500"><i class="fas fa-city mr-1 text-blue-500"></i> City</p>
                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($hospital['city']); ?></p>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                <p class="text-gray-500"><i class="fas fa-map-marker-alt mr-1 text-blue-500"></i> Address</p>
                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($hospital['address']); ?></p>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                <p class="text-gray-500"><i class="fas fa-phone mr-1 text-blue-500"></i> Contact</p>
                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($hospital['contact_number']); ?></p>
            </div>

            <div class="flex flex-col justify-center bg-blue-50 border border-blue-200 rounded p-4">
                <p class="text-gray-500"><i class="fas fa-procedures mr-1 text-blue-500"></i> Total Ventilators</p>
                <p class="text-xl font-semibold text-blue-700">
                    <?php echo $hospital['total_ventilators']; ?>
                </p>
            </div>
        </div>

        <!-- Available Ventilators -->
        <div class="bg-green-50 border border-green-200 rounded p-4 mb-6">
            <p class="text-gray-600 font-medium mb-1">
                <i class="fas fa-heartbeat text-green-600 mr-2"></i>Available Ventilators
            </p>
            <span class="text-2xl font-bold text-green-700">
                <?php echo $hospital['available_ventilators']; ?>
            </span>
        </div>

        <!-- Update Form -->
        <form action="update_ventilators.php" method="POST" class="mb-6">
            <label class="block mb-2 text-sm font-medium text-gray-700">
                <i class="fas fa-edit text-teal-600 mr-1"></i> Update Available Ventilators
            </label>
            <input type="number" name="available" min="0" max="<?php echo $hospital['total_ventilators']; ?>"
                value="<?php echo $hospital['available_ventilators']; ?>" required
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-teal-500 mb-4 shadow-sm" />
            <button
                class="w-full bg-teal-600 text-white py-2 rounded hover:bg-teal-700 transition duration-200 font-medium">
                <i class="fas fa-sync-alt mr-2"></i>Update Ventilators
            </button>
        </form>

        <!-- Logout Button -->
        <form action="logout.php" method="POST">
            <button type="submit"
                class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700 transition duration-200 font-medium">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </button>
        </form>
    </div>


    <?php
    include 'footer.php'; // Include the footer
    ?>

</body>

</html>