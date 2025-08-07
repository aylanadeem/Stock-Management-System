<?php
require_once "database.php";
session_start();

if(isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];

    // Get current order info
    $stmt = $conn->prepare("SELECT uniform_id, quantity, status FROM orders WHERE id=?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if($order) {
        $uniform_id = $order['uniform_id'];
        $qty = $order['quantity'];
        $old_status = $order['status'];

        // Update stock only if status changes from Pending/Cancelled to Completed
        if($old_status != "Completed" && $new_status == "Completed") {
            $stmt2 = $conn->prepare("UPDATE uniform SET quantity = quantity - ? WHERE id=?");
            $stmt2->bind_param("ii", $qty, $uniform_id);
            $stmt2->execute();
        }

        // If status changes from Completed to Pending/Cancelled, add back stock
        if($old_status == "Completed" && $new_status != "Completed") {
            $stmt3 = $conn->prepare("UPDATE uniform SET quantity = quantity + ? WHERE id=?");
            $stmt3->bind_param("ii", $qty, $uniform_id);
            $stmt3->execute();
        }

        // Update order status
        $stmt4 = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt4->bind_param("si", $new_status, $order_id);
        $stmt4->execute();

        // Set session alert
        $_SESSION['status_alert'] = "Order status updated to $new_status!";
    }
}

header("Location: vieworders.php");
exit;
