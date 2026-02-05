<?php
$page_title = 'Order Report';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';
$payment_filter = isset($_GET['payment']) ? sanitize_input($_GET['payment']) : '';
$date_from = isset($_GET['date_from']) ? sanitize_input($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? sanitize_input($_GET['date_to']) : '';

// Build query
$query = "SELECT o.*, c.name as customer_name 
          FROM orders o 
          JOIN customers c ON o.customer_id = c.id 
          WHERE 1=1";

if (!empty($status_filter)) {
    $query .= " AND o.status = '$status_filter'";
}

if (!empty($payment_filter)) {
    $query .= " AND o.payment_status = '$payment_filter'";
}

if (!empty($date_from)) {
    $query .= " AND DATE(o.order_date) >= '$date_from'";
}

if (!empty($date_to)) {
    $query .= " AND DATE(o.order_date) <= '$date_to'";
}

$query .= " ORDER BY o.order_date DESC";

$result = $conn->query($query);
$orders = $result->fetch_all(MYSQLI_ASSOC);

// Calculate statistics
$total_orders = count($orders);
$total_revenue = 0;
$paid_orders = 0;
$pending_orders = 0;

foreach ($orders as $order) {
    $total_revenue += $order['total_amount'];
    if ($order['payment_status'] === 'paid') {
        $paid_orders++;
    }
    if ($order['status'] === 'pending') {
        $pending_orders++;
    }
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Order Report</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card primary">
            <div class="card-body">
                <h6 class="stats-label">Total Orders</h6>
                <h3 class="stats-value"><?php echo $total_orders; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card success">
            <div class="card-body">
                <h6 class="stats-label">Paid Orders</h6>
                <h3 class="stats-value"><?php echo $paid_orders; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card warning">
            <div class="card-body">
                <h6 class="stats-label">Pending Orders</h6>
                <h3 class="stats-value"><?php echo $pending_orders; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card info">
            <div class="card-body">
                <h6 class="stats-label">Total Revenue</h6>
                <h3 class="stats-value" style="font-size: 1.3rem;"><?php echo format_currency($total_revenue); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-funnel"></i> Filters
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="delivered" <?php echo $status_filter === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Payment Status</label>
                        <select class="form-select" name="payment">
                            <option value="">All Payment</option>
                            <option value="unpaid" <?php echo $payment_filter === 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="partial" <?php echo $payment_filter === 'partial' ? 'selected' : ''; ?>>Partial</option>
                            <option value="paid" <?php echo $payment_filter === 'paid' ? 'selected' : ''; ?>>Paid</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-table"></i> Order Details</span>
                <button onclick="window.print()" class="btn btn-sm btn-primary no-print">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th class="no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($order['order_number']); ?></strong></td>
                                    <td><?php echo format_date($order['order_date']); ?></td>
                                    <td><?php echo escape_html($order['customer_name']); ?></td>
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
                                    <td class="no-print">
                                        <a href="../orders/view_order.php?id=<?php echo $order['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No orders found</td>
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
