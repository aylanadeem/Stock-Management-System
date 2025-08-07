<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-gray-100 to-gray-200 min-h-screen flex flex-col">

<!-- Header -->
<header class="bg-gradient-to-r from-teal-500 to-teal-700 text-white shadow-md py-6">
    <div class="max-w-5xl mx-auto flex justify-between items-center px-6">
        <h1 class="text-3xl font-extrabold flex items-center gap-3 drop-shadow-md">
            📦 Uniform Stock Dashboard
        </h1>
        <p class="bg-white text-teal-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition duration-300 shadow-md">
           Laraib Publishers
        </p>
    </div>
</header>

<!-- Main Content -->
<main class="flex-grow max-w-5xl mx-auto p-6 grid grid-cols-1 sm:grid-cols-2 gap-8">

    <!-- View Stock -->
    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 flex flex-col items-center">
        <span class="text-6xl mb-4 animate-bounce">📊</span>
        <h2 class="text-2xl font-bold text-teal-700 mb-2">Stock</h2>
        <p class="text-gray-500 mt-2 text-center text-lg">View all available uniforms in stock.</p>
        <a href="totalstock.php" class="mt-6 bg-gradient-to-r from-teal-600 to-teal-500 text-white px-8 py-3 rounded-full hover:scale-105 transform transition duration-300 font-semibold shadow-lg">
            View Stock
        </a>
    </div>

   <!-- View Orders -->
<div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 flex flex-col items-center">
    <span class="text-6xl mb-4 animate-bounce">🆕</span>
    <h2 class="text-2xl font-bold text-teal-700 mb-2">Orders</h2>
    <p class="text-gray-500 mt-2 text-center text-lg">View all orders made.</p>
    <a href="vieworders.php" class="mt-6 bg-gradient-to-r from-teal-600 to-teal-500 text-white px-8 py-3 rounded-full hover:scale-105 transform transition duration-300 font-semibold shadow-lg">
        View Orders
    </a>
</div>


    <!-- Add Stock -->
    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 flex flex-col items-center">
        <span class="text-6xl mb-4 animate-bounce">➕</span>
        <h2 class="text-2xl font-bold text-teal-700 mb-2">Add Stock</h2>
        <p class="text-gray-500 mt-2 text-center text-lg">Add new uniforms to the stock.</p>
        <a href="addstock.php" class="mt-6 bg-gradient-to-r from-teal-600 to-teal-500 text-white px-8 py-3 rounded-full hover:scale-105 transform transition duration-300 font-semibold shadow-lg">
            Add Stock
        </a>
    </div>

   <!-- Add Order -->
 <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 flex flex-col items-center">
    <span class="text-6xl mb-4 animate-bounce">📝</span>
    <h2 class="text-2xl font-bold text-teal-700 mb-2">Add Order</h2>
    <p class="text-gray-500 mt-2 text-center text-lg">Place a new uniform order.</p>
    <a href="addorder.php" class="mt-6 bg-gradient-to-r from-teal-600 to-teal-500 text-white px-8 py-3 rounded-full hover:scale-105 transform transition duration-300 font-semibold shadow-lg">
        Add Order
    </a>
</div>


</main>

<!-- Footer -->
<footer class="bg-gray-300 text-gray-700 text-center py-5 mt-10 shadow-inner">
    © Laraib Publishers Uniform Management System
</footer>

</body>
</html>
