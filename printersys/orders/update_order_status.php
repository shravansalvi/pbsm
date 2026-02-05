<?php
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = sanitize_input($_POST['status']);
    $payment_status = sanitize_input($_POST['payment_status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status = ?, payment_status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $payment_status, $order_id);
    
    if ($stmt->execute()) {
        set_flash_message('Order status updated successfully!', 'success');
    } else {
        set_flash_message('Failed to update order status.', 'danger');
    }
    
    $stmt->close();
}

redirect(BASE_URL . 'orders/view_order.php?id=' . $order_id);
?>
