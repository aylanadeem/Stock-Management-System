<?php
require_once "database.php";
session_start();

// Group uniforms by unique combination and sum quantity
$sql = "
    SELECT name, class, section, type, size, SUM(quantity) AS total_qty, DATE(MIN(date_added)) AS date_added
    FROM uniform
    GROUP BY name, class, section, type, size
    ORDER BY date_added DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center p-6">

    <!-- Page Title -->
    <h1 class="text-3xl font-bold text-center text-teal-700 mb-6 flex items-center gap-2">
        📦 Total Stock
    </h1>

    <!-- Alerts -->
    <?php if(isset($_SESSION['success'])): ?>
        <p id="successAlert" class="text-green-600 font-semibold mb-4 px-4 py-2 rounded  transition-opacity duration-1000">
            <?= $_SESSION['success']; ?>
        </p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if(alert){
                alert.style.opacity = '0';
                setTimeout(() => alert.style.display = 'none', 100);
            }
        }, 3000);
    </script>

    <!-- Table Container -->
    <div class="overflow-x-auto w-full max-w-5xl bg-white shadow-xl rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-teal-600 text-white text-lg">
                <tr>
                    <th class="py-3 px-4 text-left">Name</th>
                    <th class="py-3 px-4 text-left">Class</th>
                    <th class="py-3 px-4 text-left">Section</th>
                    <th class="py-3 px-4 text-left">Type</th>
                    <th class="py-3 px-4 text-left">Size</th>
                    <th class="py-3 px-4 text-left">Quantity</th>
                    <th class="py-3 px-4 text-left">Date Added</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50 transition-all duration-150">
                        <td class="py-3 px-4 text-black font-medium"><?php echo $row['name']; ?></td>
                        <td class="py-3 px-4 text-gray-700"><?php echo $row['class']; ?></td>
                        <td class="py-3 px-4 text-gray-700"><?php echo $row['section']; ?></td>
                        <td class="py-3 px-4 text-gray-700"><?php echo $row['type']; ?></td>
                        <td class="py-3 px-4 text-gray-700"><?php echo $row['size']; ?></td>
                        <td class="py-3 px-4 text-center font-bold text-teal-600">
                            <?php echo $row['total_qty']; ?>
                        </td>
                        <td class="py-3 px-4 text-gray-700">
                            <?php echo $row['date_added']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="py-6 text-center text-red-600 font-semibold">
                        No uniforms added yet! 😔
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Buttons Container -->
    <div class="mt-6 w-full max-w-5xl flex justify-between">
        <a href="dashboard.php" 
           class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition">
            ⬅️ Back
        </a>

        <a href="addstock.php" 
           class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition">
            ➕ Add New Uniform
        </a>
    </div>

</body>
</html>
