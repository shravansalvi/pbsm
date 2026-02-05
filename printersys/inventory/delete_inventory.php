<?php
require_once '../includes/auth_check.php';

$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($item_id > 0) {
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    
    if ($stmt->execute()) {
        set_flash_message('Inventory item deleted successfully.', 'success');
    } else {
        set_flash_message('Failed to delete inventory item.', 'danger');
    }
    $stmt->close();
} else {
    set_flash_message('Invalid item ID.', 'danger');
}

redirect(BASE_URL . 'inventory/inventory.php');
?>
