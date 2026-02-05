<?php
$page_title = 'Monthly Revenue Report';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . '../dashboard.php');
}

// Get month and year parameters
$month = isset($_GET['month']) ? intval($_GET['month']) : date('m');
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Get monthly revenue data
$query = "SELECT 
            COUNT(*) as total_orders,
            SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as total_revenue,
            SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_orders
          FROM orders 
          WHERE MONTH(order_date) = $month AND YEAR(order_date) = $year";
$result = $conn->query($query);
$stats = $result->fetch_assoc();

// Get daily breakdown
$daily_query = "SELECT 
                  DATE(order_date) as date,
                  SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as revenue,
                  COUNT(*) as orders
                FROM orders 
                WHERE MONTH(order_date) = $month AND YEAR(order_date) = $year
                GROUP BY DATE(order_date)
                ORDER BY date";
$daily_data = $conn->query($daily_query)->fetch_all(MYSQLI_ASSOC);

// Prepare chart data
$dates = [];
$revenues = [];
foreach ($daily_data as $row) {
    $dates[] = format_date($row['date']);
    $revenues[] = $row['revenue'];
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-graph-up"></i> Monthly Revenue Report</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" action="" class="row g-2">
            <div class="col-md-5">
                <select class="form-select" name="month">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>>
                        <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="year">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">View</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stats-card primary">
            <div class="card-body">
                <h6 class="stats-label">Total Orders</h6>
                <h3 class="stats-value"><?php echo $stats['total_orders']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card success">
            <div class="card-body">
                <h6 class="stats-label">Paid Orders</h6>
                <h3 class="stats-value"><?php echo $stats['paid_orders']; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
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
                <i class="bi bi-bar-chart"></i> Daily Revenue Chart
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Daily Revenue (₹)',
            data: <?php echo json_encode($revenues); ?>,
            borderColor: 'rgb(74, 144, 226)',
            backgroundColor: 'rgba(74, 144, 226, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
