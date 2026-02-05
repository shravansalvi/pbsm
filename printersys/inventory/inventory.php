<?php
$page_title = 'Inventory';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

// Get filter parameters
$category_filter = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query
$query = "SELECT * FROM inventory WHERE 1=1";

if (!empty($category_filter)) {
    $query .= " AND category = '$category_filter'";
}

if (!empty($search)) {
    $query .= " AND item_name LIKE '%$search%'";
}

$query .= " ORDER BY status DESC, quantity ASC";

$result = $conn->query($query);
$inventory_items = $result->fetch_all(MYSQLI_ASSOC);

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-box-seam"></i> Inventory Management</h2>
            <a href="add_inventory.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Item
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
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form method="GET" action="">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search items..." 
                                       value="<?php echo escape_html($search); ?>">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" onchange="window.location.href='?category=' + this.value">
                            <option value="">All Categories</option>
                            <option value="paper" <?php echo $category_filter === 'paper' ? 'selected' : ''; ?>>Paper</option>
                            <option value="ink" <?php echo $category_filter === 'ink' ? 'selected' : ''; ?>>Ink</option>
                            <option value="toner" <?php echo $category_filter === 'toner' ? 'selected' : ''; ?>>Toner</option>
                            <option value="other" <?php echo $category_filter === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <!-- Inventory Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($inventory_items) > 0): ?>
                                <?php foreach ($inventory_items as $item): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($item['item_name']); ?></strong></td>
                                    <td><?php echo ucfirst($item['category']); ?></td>
                                    <td>
                                        <strong class="<?php echo $item['quantity'] <= $item['min_stock_level'] ? 'text-danger' : 'text-success'; ?>">
                                            <?php echo $item['quantity']; ?>
                                        </strong>
                                    </td>
                                    <td><?php echo escape_html($item['unit']); ?></td>
                                    <td><?php echo $item['min_stock_level']; ?></td>
                                    <td>
                                        <?php
                                        $status_class = 'success';
                                        if ($item['status'] === 'low_stock') $status_class = 'warning';
                                        if ($item['status'] === 'out_of_stock') $status_class = 'danger';
                                        ?>
                                        <span class="badge bg-<?php echo $status_class; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $item['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo format_datetime($item['last_updated']); ?></td>
                                    <td class="action-buttons">
                                        <a href="update_stock.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-sm btn-info" title="Update Stock">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </a>
                                        <a href="edit_inventory.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="delete_inventory.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-sm btn-danger" title="Delete"
                                           onclick="return confirmDelete('Are you sure you want to delete this item?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No inventory items found</td>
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
