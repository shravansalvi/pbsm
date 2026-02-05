<?php
$page_title = 'Employees';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

// Check if user is admin
if (!is_admin()) {
    set_flash_message('Access denied. Admin privileges required.', 'danger');
    redirect(BASE_URL . 'dashboard.php');
}

// Get all employees
$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($query);
$employees = $result->fetch_all(MYSQLI_ASSOC);

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person-badge"></i> Employee Management</h2>
            <a href="add_employee.php" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Add Employee
            </a>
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
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><?php echo $employee['id']; ?></td>
                                <td><strong><?php echo escape_html($employee['username']); ?></strong></td>
                                <td><?php echo escape_html($employee['full_name']); ?></td>
                                <td><?php echo escape_html($employee['email']); ?></td>
                                <td><?php echo escape_html($employee['phone']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $employee['role'] === 'admin' ? 'danger' : 'info'; ?>">
                                        <?php echo ucfirst($employee['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo get_status_badge($employee['status']); ?>">
                                        <?php echo ucfirst($employee['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo format_date($employee['created_at']); ?></td>
                                <td class="action-buttons">
                                    <a href="employee_orders.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-info" title="View Orders">
                                        <i class="bi bi-list-ul"></i>
                                    </a>
                                    <?php if ($employee['id'] != $_SESSION['user_id']): ?>
                                    <a href="edit_employee.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_employee.php?id=<?php echo $employee['id']; ?>" 
                                       class="btn btn-sm btn-danger" title="Delete"
                                       onclick="return confirmDelete('Are you sure you want to delete this employee?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
