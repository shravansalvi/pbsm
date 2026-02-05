<?php
$page_title = 'Daily Sales Report';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . '../dashboard.php');
}

// Get date parameter
$report_date = isset($_GET['date']) ? sanitize_input($_GET['date']) : date('Y-m-d');

// Get daily statistics
$query = "SELECT 
            COUNT(*) as total_orders,
            SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as total_revenue,
            SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_orders,
            SUM(CASE WHEN payment_status = 'unpaid' THEN 1 ELSE 0 END) as unpaid_orders,
            SUM(CASE WHEN payment_status = 'partial' THEN 1 ELSE 0 END) as partial_orders
          FROM orders 
          WHERE DATE(order_date) = '$report_date'";
$result = $conn->query($query);
$stats = $result->fetch_assoc();

// Get orders for the day
$orders_query = "SELECT o.*, c.name as customer_name 
                 FROM orders o 
                 JOIN customers c ON o.customer_id = c.id 
                 WHERE DATE(o.order_date) = '$report_date' 
                 ORDER BY o.created_at DESC";
$orders = $conn->query($orders_query)->fetch_all(MYSQLI_ASSOC);
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-calendar-day"></i> Daily Sales Report</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <form method="GET" action="">
            <div class="input-group">
                <input type="date" class="form-control" name="date" value="<?php echo $report_date; ?>">
                <button type="submit" class="btn btn-primary">View Report</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card primary">
            <div class="card-body">
                <h6 class="stats-label">Total Orders</h6>
                <h3 class="stats-value"><?php echo $stats['total_orders']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card success">
            <div class="card-body">
                <h6 class="stats-label">Paid Orders</h6>
                <h3 class="stats-value"><?php echo $stats['paid_orders']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card warning">
            <div class="card-body">
                <h6 class="stats-label">Pending Payment</h6>
                <h3 class="stats-value"><?php echo $stats['unpaid_orders'] + $stats['partial_orders']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card info">
            <div class="card-body">
                <h6 class="stats-label">Total Revenue</h6>
                <h3 class="stats-value" style="font-size: 1.5rem;"><?php echo format_currency($stats['total_revenue']); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> Orders for <?php echo format_date($report_date); ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($order['order_number']); ?></strong></td>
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
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No orders found for this date</td>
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
