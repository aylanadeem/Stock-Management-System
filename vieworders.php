<?php
require_once "database.php";
session_start();
$sql = "SELECT o.id, u.name, u.class, u.section, u.type, u.size, o.quantity, DATE(o.order_date) AS order_date, o.status
        FROM orders o
        JOIN uniform u ON o.uniform_id = u.id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Orders</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center p-6">

    <h1 class="text-3xl font-bold text-center text-teal-700 mb-6 flex items-center gap-2">
        📦 All Orders
    </h1>

    <!-- Status Alert -->
    <?php if(isset($_SESSION['status_alert'])): ?>
        <p id="statusAlert" class="text-green-600 font-semibold mb-4 px-4 py-2 rounded transition-all duration-700 ease-in-out transform">
            <?= $_SESSION['status_alert']; ?>
        </p>
        <?php unset($_SESSION['status_alert']); ?>
    <?php endif; ?>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('statusAlert');
            if(alert){
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.style.display = 'none', 700);
            }
        }, 3000);
    </script>

    <!-- Table Container -->
    <div class="overflow-x-auto w-full max-w-5xl bg-white shadow-xl rounded-xl border border-gray-200 transition-shadow duration-500 ease-in-out hover:shadow-2xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-teal-600 text-white text-lg">
                <tr>
                    <th class="py-3 px-4 text-left">Name</th>
                    <th class="py-3 px-4 text-left">Class</th>
                    <th class="py-3 px-4 text-left">Section</th>
                    <th class="py-3 px-4 text-left">Type</th>
                    <th class="py-3 px-4 text-left">Size</th>
                    <th class="py-3 px-4 text-left">Quantity Ordered</th>
                    <th class="py-3 px-4 text-left">Order Date</th>
                    <th class="py-3 px-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-teal-50 transition-colors duration-300 ease-in-out">
                            <td class="py-2 px-4 text-black font-bold"><?= $row['name'] ?></td>
                            <td class="py-2 px-4 text-gray-700"><?= $row['class'] ?></td>
                            <td class="py-2 px-4 text-gray-700"><?= $row['section'] ?></td>
                            <td class="py-2 px-4 text-gray-700"><?= $row['type'] ?></td>
                            <td class="py-2 px-4 text-gray-700"><?= $row['size'] ?></td>
                            <td class="py-2 px-4 text-center font-bold text-teal-600"><?= $row['quantity'] ?></td>
                            <td class="py-2 px-4 text-gray-700"><?= $row['order_date'] ?></td>
                            <td class="py-2 px-4">
                                <form method="post" action="update_status.php" class="flex gap-2 items-center">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="status" class="border rounded px-2 py-1 text-sm transition-colors duration-300 ease-in-out">
                                        <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                                        <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                                        <option value="Cancelled" <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-3 py-1 rounded font-semibold text-sm transition-colors duration-300 ease-in-out">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="py-4 text-center text-red-600 font-semibold">
                            No orders placed yet! 😔
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Buttons -->
    <div class="mt-6 w-full max-w-5xl flex justify-between">
        <a href="dashboard.php" 
           class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition-colors duration-300 ease-in-out">
            ⬅️ Back
        </a>

        <a href="addorder.php" 
           class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition-colors duration-300 ease-in-out">
            ➕ Add New Order
        </a>
    </div>

</body>
</html>
