<?php
require_once "database.php";

$error = "";
$success = "";

if (isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
    $class = trim($_POST["class"]);
    $section = trim($_POST["section"]);
    $type = trim($_POST["type"]);
    $size = trim($_POST["size"]);
    $quantity = trim($_POST["quantity"]);

    // Server-side validation
    if (empty($name) || empty($class) || empty($section) || empty($type) || empty($size) || empty($quantity)) {
        $error = "All fields are required!";
    } elseif (!is_numeric($quantity) || $quantity <= 0) {
        $error = "Quantity must be a positive number!";
    } else {
        $sql = "INSERT INTO uniform (name, class, section, type, size, quantity) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $class, $section, $type, $size, $quantity);

        if ($stmt->execute()) {
            $success = "Uniform added successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        if(empty($error)){
            $_SESSION['success'] = "Uniform added successfully!";
            header("location:totalstock.php");
            exit();
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Uniform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
<form action="addstock.php" method="post" 
      class="bg-white p-6 rounded-xl shadow-xl w-96 space-y-4 border border-gray-200 relative">

    <!-- Back Arrow Button -->
    <button type="button" onclick="window.location.href='dashboard.php';" 
            class="absolute mt-2 -top-2 left-4 text-teal-600 hover:text-teal-700 text-4xl font-extrabold transition">
        ←
    </button>

    <h2 class="text-2xl font-bold text-center text-teal-700 mt-6">
        Add Uniform
    </h2>

    <!-- Display error or success -->
    <?php if($error): ?>
        <p class="text-red-600 font-semibold"><?= $error ?></p>
    <?php endif; ?>
    <?php if($success): ?>
        <p class="text-green-600 font-semibold"><?= $success ?></p>
    <?php endif; ?>

    <!-- Name -->
    <input type="text" name="name" placeholder="Enter Uniform Name"
           class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500"
           value="<?= htmlspecialchars($name ?? '') ?>">

    <!-- Class -->
    <input type="text" name="class" placeholder="Enter Class"
           class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500"
           value="<?= htmlspecialchars($class ?? '') ?>">

    <!-- Section -->
    <input type="text" name="section" placeholder="Enter Section"
           class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500"
           value="<?= htmlspecialchars($section ?? '') ?>">

    <!-- Uniform Type -->
    <select name="type"
            class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500">
        <option value="">Select Uniform Type</option>
        <option value="Summer" <?= (isset($type) && $type=="Summer")?"selected":"" ?>>Summer</option>
        <option value="Winter" <?= (isset($type) && $type=="Winter")?"selected":"" ?>>Winter</option>
    </select>

    <!-- Size -->
    <select name="size"
            class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500">
        <option value="">Select Uniform Size</option>
        <option value="Extra small" <?= (isset($size) && $size=="Extra small")?"selected":"" ?>>XS</option>
        <option value="Small" <?= (isset($size) && $size=="Small")?"selected":"" ?>>S</option>
        <option value="Large" <?= (isset($size) && $size=="Large")?"selected":"" ?>>L</option>
        <option value="Extra Large" <?= (isset($size) && $size=="Extra Large")?"selected":"" ?>>XL</option>
    </select>

    <!-- Quantity -->
    <input type="number" name="quantity" placeholder="Enter Quantity"
           class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-teal-500"
           value="<?= htmlspecialchars($quantity ?? '') ?>">

    <!-- Submit --> 
    <button type="submit" name="submit" 
            class="w-full bg-teal-600 hover:bg-teal-700 text-white py-2 rounded-lg transition font-semibold">
        Add Uniform
    </button>

</form>


</body>
</html>
