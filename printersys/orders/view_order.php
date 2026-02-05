<?php
$page_title = 'View Order';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order = get_order_by_id($conn, $order_id);

if (!$order) {
    set_flash_message('Order not found.', 'danger');
    redirect(BASE_URL . 'orders/orders.php');
}

$order_items = get_order_items($conn, $order_id);

// Check if invoice exists
$invoice_query = $conn->query("SELECT * FROM invoices WHERE order_id = $order_id");
$invoice = $invoice_query->fetch_assoc();

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-eye"></i> Order Details</h2>
            <div>
                <?php if (!$invoice): ?>
                <a href="../invoices/generate_invoice.php?order_id=<?php echo $order_id; ?>" class="btn btn-success">
                    <i class="bi bi-receipt"></i> Generate Invoice
                </a>
                <?php else: ?>
                <a href="../invoices/view_invoice.php?id=<?php echo $invoice['id']; ?>" class="btn btn-info">
                    <i class="bi bi-receipt"></i> View Invoice
                </a>
                <?php endif; ?>
                <a href="orders.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
        
        <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- Order Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Order Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Order #<?php echo escape_html($order['order_number']); ?></h5>
                        <p class="mb-1"><strong>Order Date:</strong> <?php echo format_date($order['order_date']); ?></p>
                        <p class="mb-1"><strong>Delivery Date:</strong> <?php echo $order['delivery_date'] ? format_date($order['delivery_date']) : 'Not set'; ?></p>
                        <p class="mb-1"><strong>Created By:</strong> <?php echo escape_html($order['created_by_name']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Customer Details</h5>
                        <p class="mb-1"><strong><?php echo escape_html($order['customer_name']); ?></strong></p>
                        <p class="mb-1"><i class="bi bi-telephone"></i> <?php echo escape_html($order['customer_phone']); ?></p>
                        <?php if ($order['customer_email']): ?>
                        <p class="mb-1"><i class="bi bi-envelope"></i> <?php echo escape_html($order['customer_email']); ?></p>
                        <?php endif; ?>
                        <?php if ($order['customer_address']): ?>
                        <p class="mb-1"><i class="bi bi-geo-alt"></i> <?php echo escape_html($order['customer_address']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($order['notes']): ?>
                <div class="alert alert-info">
                    <strong>Notes:</strong> <?php echo escape_html($order['notes']); ?>
                </div>
                <?php endif; ?>
                
                <h5 class="mt-4 mb-3">Order Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Service</th>
                                <th>Quantity</th>
                                <th>Size</th>
                                <th>Paper Type</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td><?php echo escape_html($item['service_name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo escape_html($item['size']); ?></td>
                                <td><?php echo escape_html($item['paper_type']); ?></td>
                                <td><?php echo format_currency($item['unit_price']); ?></td>
                                <td><?php echo format_currency($item['subtotal']); ?></td>
                            </tr>
                            <?php if ($item['notes']): ?>
                            <tr>
                                <td colspan="6" class="text-muted"><small>Note: <?php echo escape_html($item['notes']); ?></small></td>
                            </tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end">Total Amount:</th>
                                <th><?php echo format_currency($order['total_amount']); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Status -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-gear"></i> Order Status
            </div>
            <div class="card-body">
                <form method="POST" action="update_order_status.php">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select class="form-select" name="status">
                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="in_progress" <?php echo $order['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select class="form-select" name="payment_status">
                            <option value="unpaid" <?php echo $order['payment_status'] === 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="partial" <?php echo $order['payment_status'] === 'partial' ? 'selected' : ''; ?>>Partial</option>
                            <option value="paid" <?php echo $order['payment_status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <i class="bi bi-info-circle"></i> Current Status
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Order Status:</strong><br>
                    <span class="badge bg-<?php echo get_status_badge($order['status']); ?> mt-1">
                        <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                    </span>
                </p>
                <p class="mb-0">
                    <strong>Payment Status:</strong><br>
                    <span class="badge bg-<?php echo get_status_badge($order['payment_status']); ?> mt-1">
                        <?php echo ucfirst($order['payment_status']); ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
