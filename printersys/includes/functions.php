<?php
/**
 * Common Functions
 * Printer Business Management System
 */

// Sanitize input to prevent XSS
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Escape output for HTML
function escape_html($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect to a page
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Format currency
function format_currency($amount) {
    return '₹' . number_format($amount, 2);
}

// Format date
function format_date($date) {
    return date('d-m-Y', strtotime($date));
}

// Format datetime
function format_datetime($datetime) {
    return date('d-m-Y h:i A', strtotime($datetime));
}

// Generate unique order number
function generate_order_number($conn) {
    $prefix = 'ORD';
    $year = date('Y');
    
    $query = "SELECT order_number FROM orders WHERE order_number LIKE '$prefix-$year-%' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_number = intval(substr($row['order_number'], -3));
        $new_number = $last_number + 1;
    } else {
        $new_number = 1;
    }
    
    return $prefix . '-' . $year . '-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}

// Generate unique invoice number
function generate_invoice_number($conn) {
    $prefix = 'INV';
    $year = date('Y');
    
    $query = "SELECT invoice_number FROM invoices WHERE invoice_number LIKE '$prefix-$year-%' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_number = intval(substr($row['invoice_number'], -3));
        $new_number = $last_number + 1;
    } else {
        $new_number = 1;
    }
    
    return $prefix . '-' . $year . '-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}

// Calculate tax amount
function calculate_tax($amount, $tax_percentage = TAX_PERCENTAGE) {
    return ($amount * $tax_percentage) / 100;
}

// Get status badge class
function get_status_badge($status) {
    $badges = [
        'pending' => 'warning',
        'in_progress' => 'info',
        'completed' => 'success',
        'delivered' => 'primary',
        'cancelled' => 'danger',
        'paid' => 'success',
        'unpaid' => 'danger',
        'partial' => 'warning',
        'active' => 'success',
        'inactive' => 'secondary'
    ];
    
    return isset($badges[$status]) ? $badges[$status] : 'secondary';
}

// Validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone number (Indian format)
function validate_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[6-9]\d{9}$/', $phone);
}

// Hash password
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Get user by ID
function get_user_by_id($conn, $user_id) {
    $stmt = $conn->prepare("SELECT id, username, full_name, email, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get customer by ID
function get_customer_by_id($conn, $customer_id) {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get order by ID
function get_order_by_id($conn, $order_id) {
    $stmt = $conn->prepare("SELECT o.*, c.name as customer_name, c.phone as customer_phone, 
                            c.email as customer_email, c.address as customer_address,
                            u.full_name as created_by_name
                            FROM orders o
                            JOIN customers c ON o.customer_id = c.id
                            JOIN users u ON o.created_by = u.id
                            WHERE o.id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get order items
function get_order_items($conn, $order_id) {
    $stmt = $conn->prepare("SELECT oi.*, s.service_name 
                            FROM order_items oi
                            JOIN services s ON oi.service_id = s.id
                            WHERE oi.order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Check low stock items
function get_low_stock_items($conn) {
    $query = "SELECT * FROM inventory WHERE quantity <= min_stock_level ORDER BY quantity ASC";
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Update inventory status based on quantity
function update_inventory_status($conn, $item_id) {
    $query = "UPDATE inventory SET status = CASE 
              WHEN quantity <= 0 THEN 'out_of_stock'
              WHEN quantity <= min_stock_level THEN 'low_stock'
              ELSE 'in_stock'
              END WHERE id = $item_id";
    return $conn->query($query);
}

// Flash message functions
function set_flash_message($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'];
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Pagination helper
function get_pagination_data($total_records, $current_page = 1, $records_per_page = RECORDS_PER_PAGE) {
    $total_pages = ceil($total_records / $records_per_page);
    $offset = ($current_page - 1) * $records_per_page;
    
    return [
        'total_records' => $total_records,
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'records_per_page' => $records_per_page,
        'offset' => $offset
    ];
}

// Log activity (optional - for audit trail)
function log_activity($conn, $user_id, $action, $description) {
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("iss", $user_id, $action, $description);
        $stmt->execute();
        $stmt->close();
    }
}
?>
