<?php
require_once '../includes/auth_check.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = get_order_by_id($conn, $order_id);

if (!$order) {
    set_flash_message('Order not found.', 'danger');
    redirect(BASE_URL . 'orders/orders.php');
}

// Check if invoice already exists
$check_query = $conn->query("SELECT id FROM invoices WHERE order_id = $order_id");
if ($check_query->num_rows > 0) {
    $existing_invoice = $check_query->fetch_assoc();
    set_flash_message('Invoice already exists for this order.', 'warning');
    redirect(BASE_URL . 'invoices/view_invoice.php?id=' . $existing_invoice['id']);
}

// Generate invoice
$invoice_number = generate_invoice_number($conn);
$invoice_date = date('Y-m-d');
$subtotal = $order['total_amount'];
$tax_percentage = TAX_PERCENTAGE;
$tax_amount = calculate_tax($subtotal, $tax_percentage);
$total_amount = $subtotal + $tax_amount;

// Insert invoice
$stmt = $conn->prepare("INSERT INTO invoices (invoice_number, order_id, invoice_date, subtotal, tax_percentage, tax_amount, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sisdddd", $invoice_number, $order_id, $invoice_date, $subtotal, $tax_percentage, $tax_amount, $total_amount);

if ($stmt->execute()) {
    $invoice_id = $conn->insert_id;
    set_flash_message('Invoice generated successfully!', 'success');
    redirect(BASE_URL . 'invoices/view_invoice.php?id=' . $invoice_id);
} else {
    set_flash_message('Failed to generate invoice.', 'danger');
    redirect(BASE_URL . 'orders/view_order.php?id=' . $order_id);
}

$stmt->close();
?>
