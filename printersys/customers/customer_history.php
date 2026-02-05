<?php
$page_title = 'Customer Order History';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$customer = get_customer_by_id($conn, $customer_id);

if (!$customer) {
    set_flash_message('Customer not found.', 'danger');
    redirect(BASE_URL . 'customers/customers.php');
}

// Get customer orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate total spent
$total_spent = 0;
foreach ($orders as $order) {
    if ($order['payment_status'] === 'paid') {
        $total_spent += $order['total_amount'];
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-clock-history"></i> Order History</h2>
            <a href="customers.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Customers
            </a>
        </div>
    </div>
</div>

<!-- Customer Info Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <h5>Customer Details</h5>
                        <p class="mb-1"><strong><?php echo escape_html($customer['name']); ?></strong></p>
                        <p class="mb-1"><i class="bi bi-telephone"></i> <?php echo escape_html($customer['phone']); ?></p>
                        <?php if ($customer['email']): ?>
                        <p class="mb-1"><i class="bi bi-envelope"></i> <?php echo escape_html($customer['email']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <h6>Total Orders</h6>
                        <h3 class="text-primary"><?php echo count($orders); ?></h3>
                    </div>
                    <div class="col-md-3">
                        <h6>Total Spent</h6>
                        <h3 class="text-success"><?php echo format_currency($total_spent); ?></h3>
                    </div>
                    <div class="col-md-3">
                        <h6>Customer Since</h6>
                        <p><?php echo format_date($customer['created_at']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> Order History
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Delivery Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($order['order_number']); ?></strong></td>
                                    <td><?php echo format_date($order['order_date']); ?></td>
                                    <td><?php echo $order['delivery_date'] ? format_date($order['delivery_date']) : '-'; ?></td>
                                    <td><?php echo format_currency($order['total_amount']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo get_status_badge($order['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo get_status_badge($order['payment_status']); ?>">
                                            <?php echo ucfirst($order['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="../orders/view_order.php?id=<?php echo $order['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No orders found for this customer</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
