<?php
$page_title = 'Dashboard';
require_once 'includes/auth_check.php';
require_once 'includes/header.php';

// Get dashboard statistics
$stats = [];

// Total orders
$result = $conn->query("SELECT COUNT(*) as total FROM orders");
$stats['total_orders'] = $result->fetch_assoc()['total'];

// Pending orders
$result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
$stats['pending_orders'] = $result->fetch_assoc()['total'];

// Completed orders
$result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status IN ('completed', 'delivered')");
$stats['completed_orders'] = $result->fetch_assoc()['total'];

// Today's revenue
$today = date('Y-m-d');
$result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(order_date) = '$today' AND payment_status = 'paid'");
$stats['today_revenue'] = $result->fetch_assoc()['revenue'];

// Monthly revenue
$month_start = date('Y-m-01');
$result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE order_date >= '$month_start' AND payment_status = 'paid'");
$stats['monthly_revenue'] = $result->fetch_assoc()['revenue'];

// Low stock items
$low_stock_items = get_low_stock_items($conn);

// Recent orders
$recent_orders_query = "SELECT o.*, c.name as customer_name 
                        FROM orders o 
                        JOIN customers c ON o.customer_id = c.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 10";
$recent_orders = $conn->query($recent_orders_query)->fetch_all(MYSQLI_ASSOC);

// Get flash message if any
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h2>
        
        <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stats-label mb-1">Total Orders</p>
                        <h3 class="stats-value"><?php echo $stats['total_orders']; ?></h3>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stats-label mb-1">Pending Orders</p>
                        <h3 class="stats-value"><?php echo $stats['pending_orders']; ?></h3>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stats-label mb-1">Completed Orders</p>
                        <h3 class="stats-value"><?php echo $stats['completed_orders']; ?></h3>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stats-label mb-1">Monthly Revenue</p>
                        <h3 class="stats-value" style="font-size: 1.5rem;"><?php echo format_currency($stats['monthly_revenue']); ?></h3>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> Recent Orders
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($recent_orders) > 0): ?>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($order['order_number']); ?></strong></td>
                                    <td><?php echo escape_html($order['customer_name']); ?></td>
                                    <td><?php echo format_date($order['order_date']); ?></td>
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
                                        <a href="orders/view_order.php?id=<?php echo $order['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View Order">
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
                <div class="text-end mt-3">
                    <a href="orders/orders.php" class="btn btn-primary">
                        View All Orders <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alerts -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i> Low Stock Alerts
            </div>
            <div class="card-body">
                <?php if (count($low_stock_items) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($low_stock_items as $item): ?>
                        <div class="list-group-item low-stock-alert">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?php echo escape_html($item['item_name']); ?></h6>
                                    <small class="text-muted">
                                        <?php echo ucfirst($item['category']); ?>
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-danger"><?php echo $item['quantity']; ?> <?php echo $item['unit']; ?></span>
                                    <br>
                                    <small class="text-muted">Min: <?php echo $item['min_stock_level']; ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-end mt-3">
                        <a href="inventory/inventory.php" class="btn btn-danger btn-sm">
                            Manage Inventory <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle"></i> All items are in stock!
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="orders/create_order.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> New Order
                    </a>
                    <a href="customers/add_customer.php" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Add Customer
                    </a>
                    <a href="inventory/add_inventory.php" class="btn btn-info">
                        <i class="bi bi-box-seam"></i> Add Inventory
                    </a>
                    <?php if (is_admin()): ?>
                    <a href="reports/daily_sales.php" class="btn btn-secondary">
                        <i class="bi bi-graph-up"></i> View Reports
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
