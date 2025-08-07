<?php
require_once "database.php";
session_start();
$error = "";
$success = "";
$names = $conn->query("SELECT DISTINCT name FROM uniform WHERE quantity > 0 ORDER BY name ASC");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $type = $_POST['type'];
    $size = $_POST['size'];
    $quantity = (int)$_POST['quantity'];

    // Check stock for exact combination
    $stmt = $conn->prepare("SELECT id, quantity FROM uniform WHERE name=? AND class=? AND section=? AND type=? AND size=?");
    $stmt->bind_param("sssss", $name, $class, $section, $type, $size);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if(!$row){
        $_SESSION['status_alert'] = "Uniform not found in stock!";
    } elseif($quantity <= 0){
        $_SESSION['status_alert'] = "Quantity must be greater than 0!";
    } elseif($quantity > $row['quantity']){
        $_SESSION['status_alert'] = "Not enough stock! Available: " . $row['quantity'];
    } else {
        // Insert order
        $stmt2 = $conn->prepare("INSERT INTO orders (uniform_id, quantity) VALUES (?, ?)");
        $stmt2->bind_param("ii", $row['id'], $quantity);
        $stmt2->execute();

        // Update stock
        $new_qty = $row['quantity'] - $quantity;
        $stmt3 = $conn->prepare("UPDATE uniform SET quantity=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
        $stmt3->bind_param("ii", $new_qty, $row['id']);
        $stmt3->execute();

        $_SESSION['status_alert'] = "Order placed successfully!";
    }

    // Redirect to vieworders.php
    header("Location: vieworders.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Place New Order</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

<form method="post" class="bg-white p-6 rounded-xl shadow-xl w-96 space-y-4 border border-gray-200 relative">

    <!-- Back Arrow Button -->
    <button type="button" onclick="window.location.href='dashboard.php';" 
            class="absolute -top-2 mt-2 left-4 text-teal-600 hover:text-teal-700 text-3xl font-extrabold transition">
        ←
    </button>

    <h2 class="text-2xl font-bold text-center text-teal-700 mt-6">
        🆕 Place New Order
    </h2>

    <!-- Name -->
    <select name="name" id="name" required class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">
        <option value="">Select Name</option>
        <?php while($r = $names->fetch_assoc()) echo "<option value='{$r['name']}'>{$r['name']}</option>"; ?>
    </select>

    <!-- Class -->
    <select name="class" id="class" required class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">
        <option value="">Select Class</option>
    </select>

    <!-- Section -->
    <select name="section" id="section" required class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">
        <option value="">Select Section</option>
    </select>

    <!-- Type -->
    <select name="type" id="type" required class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">
        <option value="">Select Type</option>
    </select>

    <!-- Size -->
    <select name="size" id="size" required class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">
        <option value="">Select Size</option>
    </select>

    <!-- Quantity -->
    <input type="number" name="quantity" placeholder="Quantity" min="1" required
           class="w-full border px-3 py-2 rounded focus:ring-2 focus:ring-teal-500">

    <!-- Submit -->
    <button type="submit" name="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white py-2 rounded-lg font-semibold">
        Place Order
    </button>

</form>

<script>
$(document).ready(function() {
    $('#name').change(function() {
        let name = $(this).val();
        if(name) {
            $.ajax({
                url: 'get_options.php',
                type: 'POST',
                data: {name: name},
                success: function(data) {
                    let res = JSON.parse(data);
                    $('#class').html(res.class);
                    $('#section').html(res.section);
                    $('#type').html(res.type);
                    $('#size').html(res.size);
                }
            });
        }
    });
});
</script>

</body>
</html>
