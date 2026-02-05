<?php
$page_title = 'Customers';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

// Get search parameter
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query
$query = "SELECT * FROM customers WHERE status = 'active'";
if (!empty($search)) {
    $query .= " AND (name LIKE '%$search%' OR phone LIKE '%$search%' OR email LIKE '%$search%')";
}
$query .= " ORDER BY created_at DESC";

$result = $conn->query($query);
$customers = $result->fetch_all(MYSQLI_ASSOC);

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Customers</h2>
            <a href="add_customer.php" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Add Customer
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
                <!-- Search Box -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by name, phone, or email..." 
                                       value="<?php echo escape_html($search); ?>">
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Customers Table -->
                <div class="table-responsive">
                    <table class="table table-hover" id="customersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($customers) > 0): ?>
                                <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?php echo $customer['id']; ?></td>
                                    <td><strong><?php echo escape_html($customer['name']); ?></strong></td>
                                    <td><?php echo escape_html($customer['phone']); ?></td>
                                    <td><?php echo escape_html($customer['email']); ?></td>
                                    <td><?php echo escape_html($customer['city']); ?></td>
                                    <td><?php echo format_date($customer['created_at']); ?></td>
                                    <td class="action-buttons">
                                        <a href="customer_history.php?id=<?php echo $customer['id']; ?>" 
                                           class="btn btn-sm btn-info" title="Order History">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                        <a href="edit_customer.php?id=<?php echo $customer['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="delete_customer.php?id=<?php echo $customer['id']; ?>" 
                                           class="btn btn-sm btn-danger" title="Delete"
                                           onclick="return confirmDelete('Are you sure you want to delete this customer?');">
                                            <i class="bi bi-trash"></i>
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
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
