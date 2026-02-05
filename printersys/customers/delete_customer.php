<?php
require_once '../includes/auth_check.php';

$customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($customer_id > 0) {
    // Check if customer has any orders
    $stmt = $conn->prepare("SELECT COUNT(*) as order_count FROM orders WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['order_count'] > 0) {
        set_flash_message('Cannot delete customer with existing orders. Please mark customer as inactive instead.', 'danger');
    } else {
        // Delete customer
        $stmt = $conn->prepare("UPDATE customers SET status = 'inactive' WHERE id = ?");
        $stmt->bind_param("i", $customer_id);
        
        if ($stmt->execute()) {
            set_flash_message('Customer deleted successfully.', 'success');
        } else {
            set_flash_message('Failed to delete customer.', 'danger');
        }
    }
    $stmt->close();
} else {
    set_flash_message('Invalid customer ID.', 'danger');
}

redirect(BASE_URL . 'customers/customers.php');
?>
