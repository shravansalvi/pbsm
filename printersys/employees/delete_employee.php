<?php
require_once '../includes/auth_check.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

$employee_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Prevent deleting self
if ($employee_id == $_SESSION['user_id']) {
    set_flash_message('You cannot delete your own account.', 'danger');
    redirect(BASE_URL . 'employees/employees.php');
}

if ($employee_id > 0) {
    $stmt = $conn->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    
    if ($stmt->execute()) {
        set_flash_message('Employee deleted successfully.', 'success');
    } else {
        set_flash_message('Failed to delete employee.', 'danger');
    }
    $stmt->close();
}

redirect(BASE_URL . 'employees/employees.php');
?>
