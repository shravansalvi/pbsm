<?php
$page_title = 'Admin Settings';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if (!is_admin()) {
    set_flash_message('Access denied.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

// Get services
$services = $conn->query("SELECT * FROM services ORDER BY category, service_name")->fetch_all(MYSQLI_ASSOC);

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-gear"></i> Admin Settings</h2>
        
        <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul"></i> Manage Services & Pricing
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Category</th>
                                <th>Base Price</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $service): ?>
                            <tr>
                                <td><strong><?php echo escape_html($service['service_name']); ?></strong></td>
                                <td><?php echo ucfirst($service['category']); ?></td>
                                <td><?php echo format_currency($service['base_price']); ?></td>
                                <td><?php echo escape_html($service['unit']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo get_status_badge($service['status']); ?>">
                                        <?php echo ucfirst($service['status']); ?>
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    <a href="edit_service.php?id=<?php echo $service['id']; ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <a href="add_service.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Service
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> System Information
            </div>
            <div class="card-body">
                <p><strong>System Version:</strong> <?php echo APP_VERSION; ?></p>
                <p><strong>Tax Rate:</strong> <?php echo TAX_PERCENTAGE; ?>%</p>
                <p><strong>Database:</strong> <?php echo DB_NAME; ?></p>
                <hr>
                <h6>Quick Links</h6>
                <div class="d-grid gap-2">
                    <a href="../employees/employees.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-person-badge"></i> Manage Employees
                    </a>
                    <a href="../reports/daily_sales.php" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-graph-up"></i> View Reports
                    </a>
                    <a href="../inventory/inventory.php" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-box-seam"></i> Manage Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
