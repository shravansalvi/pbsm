<?php
$page_title = 'Customer Report';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$city_filter = isset($_GET['city']) ? sanitize_input($_GET['city']) : '';

// Build query for customer statistics
$query = "SELECT 
            c.id,
            c.name,
            c.phone,
            c.email,
            c.city,
            COUNT(o.id) as total_orders,
            SUM(CASE WHEN o.payment_status = 'paid' THEN o.total_amount ELSE 0 END) as total_spent,
            MAX(o.order_date) as last_order_date
          FROM customers c
          LEFT JOIN orders o ON c.id = o.customer_id
          WHERE c.status = 'active'";

if (!empty($search)) {
    $query .= " AND (c.name LIKE '%$search%' OR c.phone LIKE '%$search%' OR c.email LIKE '%$search%')";
}

if (!empty($city_filter)) {
    $query .= " AND c.city = '$city_filter'";
}

$query .= " GROUP BY c.id ORDER BY total_spent DESC";

$result = $conn->query($query);
$customers = $result->fetch_all(MYSQLI_ASSOC);

// Get all cities for filter
$cities_query = $conn->query("SELECT DISTINCT city FROM customers WHERE status = 'active' AND city IS NOT NULL ORDER BY city");
$cities = $cities_query->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$total_customers = count($customers);
$total_revenue = 0;
$total_orders = 0;
foreach ($customers as $customer) {
    $total_revenue += $customer['total_spent'];
    $total_orders += $customer['total_orders'];
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-people"></i> Customer Report</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stats-card primary">
            <div class="card-body">
                <h6 class="stats-label">Total Customers</h6>
                <h3 class="stats-value"><?php echo $total_customers; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card success">
            <div class="card-body">
                <h6 class="stats-label">Total Orders</h6>
                <h3 class="stats-value"><?php echo $total_orders; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card info">
            <div class="card-body">
                <h6 class="stats-label">Total Revenue</h6>
                <h3 class="stats-value" style="font-size: 1.5rem;"><?php echo format_currency($total_revenue); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-table"></i> Customer Details
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form method="GET" action="">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search customers..." 
                                       value="<?php echo escape_html($search); ?>">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" onchange="window.location.href='?city=' + this.value + '<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>'">
                            <option value="">All Cities</option>
                            <?php foreach ($cities as $city): ?>
                            <option value="<?php echo escape_html($city['city']); ?>" 
                                    <?php echo $city_filter === $city['city'] ? 'selected' : ''; ?>>
                                <?php echo escape_html($city['city']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5 text-end">
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="bi bi-printer"></i> Print Report
                        </button>
                    </div>
                </div>
                
                <!-- Customer Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Total Orders</th>
                                <th>Total Spent</th>
                                <th>Last Order</th>
                                <th class="no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($customers) > 0): ?>
                                <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($customer['name']); ?></strong></td>
                                    <td><?php echo escape_html($customer['phone']); ?></td>
                                    <td><?php echo escape_html($customer['city']); ?></td>
                                    <td><?php echo $customer['total_orders']; ?></td>
                                    <td><strong><?php echo format_currency($customer['total_spent']); ?></strong></td>
                                    <td><?php echo $customer['last_order_date'] ? format_date($customer['last_order_date']) : 'N/A'; ?></td>
                                    <td class="no-print">
                                        <a href="../customers/customer_history.php?id=<?php echo $customer['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No customers found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="3"><strong>TOTAL</strong></td>
                                <td><strong><?php echo $total_orders; ?></strong></td>
                                <td><strong><?php echo format_currency($total_revenue); ?></strong></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
