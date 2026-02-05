<?php
$page_title = 'Update Stock';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errors = [];

// Get item details
$stmt = $conn->prepare("SELECT * FROM inventory WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    set_flash_message('Inventory item not found.', 'danger');
    redirect(BASE_URL . 'inventory/inventory.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize_input($_POST['action']);
    $change_quantity = floatval($_POST['change_quantity']);
    
    if ($change_quantity <= 0) {
        $errors[] = 'Quantity must be greater than zero.';
    }
    
    if (empty($errors)) {
        $new_quantity = $item['quantity'];
        
        if ($action === 'add') {
            $new_quantity += $change_quantity;
        } elseif ($action === 'subtract') {
            $new_quantity -= $change_quantity;
            if ($new_quantity < 0) {
                $new_quantity = 0;
            }
        }
        
        // Determine new status
        $status = 'in_stock';
        if ($new_quantity <= 0) {
            $status = 'out_of_stock';
        } elseif ($new_quantity <= $item['min_stock_level']) {
            $status = 'low_stock';
        }
        
        // Update stock
        $stmt = $conn->prepare("UPDATE inventory SET quantity = ?, status = ? WHERE id = ?");
        $stmt->bind_param("dsi", $new_quantity, $status, $item_id);
        
        if ($stmt->execute()) {
            set_flash_message('Stock updated successfully!', 'success');
            redirect(BASE_URL . 'inventory/inventory.php');
        } else {
            $errors[] = 'Failed to update stock.';
        }
        $stmt->close();
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-arrow-repeat"></i> Update Stock</h2>
            <a href="inventory.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Inventory
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Current Stock Information
            </div>
            <div class="card-body">
                <h5><?php echo escape_html($item['item_name']); ?></h5>
                <p class="mb-1"><strong>Category:</strong> <?php echo ucfirst($item['category']); ?></p>
                <p class="mb-1"><strong>Current Quantity:</strong> 
                    <span class="badge bg-<?php echo $item['quantity'] <= $item['min_stock_level'] ? 'danger' : 'success'; ?> fs-6">
                        <?php echo $item['quantity']; ?> <?php echo $item['unit']; ?>
                    </span>
                </p>
                <p class="mb-1"><strong>Minimum Stock Level:</strong> <?php echo $item['min_stock_level']; ?> <?php echo $item['unit']; ?></p>
                <p class="mb-0"><strong>Status:</strong> 
                    <?php
                    $status_class = 'success';
                    if ($item['status'] === 'low_stock') $status_class = 'warning';
                    if ($item['status'] === 'out_of_stock') $status_class = 'danger';
                    ?>
                    <span class="badge bg-<?php echo $status_class; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $item['status'])); ?>
                    </span>
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Update Stock Quantity
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="action" class="form-label">Action <span class="text-danger">*</span></label>
                        <select class="form-select" id="action" name="action" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Remove Stock</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="change_quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="change_quantity" name="change_quantity" 
                               step="0.01" min="0.01" required>
                        <small class="text-muted">Enter the amount to add or remove</small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Stock
                        </button>
                        <a href="inventory.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
