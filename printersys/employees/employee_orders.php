<?php
$page_title = 'Employee Orders';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

$employee_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$employee = get_user_by_id($conn, $employee_id);

if (!$employee) {
    set_flash_message('Employee not found.', 'danger');
    redirect(BASE_URL . 'employees/employees.php');
}

// Get employee orders
$query = "SELECT o.*, c.name as customer_name 
          FROM employee_orders eo
          JOIN orders o ON eo.order_id = o.id
          JOIN customers c ON o.customer_id = c.id
          WHERE eo.employee_id = $employee_id
          ORDER BY o.order_date DESC";
$result = $conn->query($query);
$orders = $result->fetch_all(MYSQLI_ASSOC);

// Calculate statistics
$total_orders = count($orders);
$total_revenue = 0;
foreach ($orders as $order) {
    if ($order['payment_status'] === 'paid') {
        $total_revenue += $order['total_amount'];
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-list-ul"></i> Employee Orders</h2>
            <a href="employees.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5>Employee Details</h5>
                        <p class="mb-1"><strong><?php echo escape_html($employee['full_name']); ?></strong></p>
                        <p class="mb-1">Username: <?php echo escape_html($employee['username']); ?></p>
                        <p class="mb-0">Role: <span class="badge bg-<?php echo $employee['role'] === 'admin' ? 'danger' : 'info'; ?>"><?php echo ucfirst($employee['role']); ?></span></p>
                    </div>
                    <div class="col-md-4">
                        <h6>Total Orders Handled</h6>
                        <h3 class="text-primary"><?php echo $total_orders; ?></h3>
                    </div>
                    <div class="col-md-4">
                        <h6>Total Revenue Generated</h6>
                        <h3 class="text-success"><?php echo format_currency($total_revenue); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cart"></i> Orders Handled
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
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): ?>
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
                                        <a href="../orders/view_order.php?id=<?php echo $order['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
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
