<?php
$page_title = 'Reports';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-graph-up"></i> Reports & Analytics</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100 hover-card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-calendar-day" style="font-size: 3rem; color: #4A90E2;"></i>
                </div>
                <h4>Daily Sales Report</h4>
                <p class="text-muted">View sales data for a specific day</p>
                <a href="daily_sales.php" class="btn btn-primary">
                    <i class="bi bi-arrow-right-circle"></i> View Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100 hover-card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-graph-up-arrow" style="font-size: 3rem; color: #50C878;"></i>
                </div>
                <h4>Monthly Revenue Report</h4>
                <p class="text-muted">Analyze monthly revenue trends</p>
                <a href="monthly_revenue.php" class="btn btn-success">
                    <i class="bi bi-arrow-right-circle"></i> View Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100 hover-card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #FFA500;"></i>
                </div>
                <h4>Order Report</h4>
                <p class="text-muted">Detailed order analysis with filters</p>
                <a href="order_report.php" class="btn btn-warning">
                    <i class="bi bi-arrow-right-circle"></i> View Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100 hover-card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-people" style="font-size: 3rem; color: #9B59B6;"></i>
                </div>
                <h4>Customer Report</h4>
                <p class="text-muted">Customer spending and order history</p>
                <a href="customer_report.php" class="btn btn-info">
                    <i class="bi bi-arrow-right-circle"></i> View Report
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
</style>

<?php require_once '../includes/footer.php'; ?>
