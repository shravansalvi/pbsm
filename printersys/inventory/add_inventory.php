<?php
$page_title = 'Add Inventory Item';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = sanitize_input($_POST['item_name']);
    $category = sanitize_input($_POST['category']);
    $quantity = floatval($_POST['quantity']);
    $unit = sanitize_input($_POST['unit']);
    $min_stock_level = floatval($_POST['min_stock_level']);
    
    // Validation
    if (empty($item_name)) {
        $errors[] = 'Item name is required.';
    }
    
    if ($quantity < 0) {
        $errors[] = 'Quantity cannot be negative.';
    }
    
    // Determine status
    $status = 'in_stock';
    if ($quantity <= 0) {
        $status = 'out_of_stock';
    } elseif ($quantity <= $min_stock_level) {
        $status = 'low_stock';
    }
    
    // Insert item
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO inventory (item_name, category, quantity, unit, min_stock_level, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsds", $item_name, $category, $quantity, $unit, $min_stock_level, $status);
        
        if ($stmt->execute()) {
            set_flash_message('Inventory item added successfully!', 'success');
            redirect(BASE_URL . 'inventory/inventory.php');
        } else {
            $errors[] = 'Failed to add inventory item.';
        }
        $stmt->close();
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-circle"></i> Add Inventory Item</h2>
            <a href="inventory.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Inventory
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="item_name" class="form-label">Item Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="item_name" name="item_name" 
                                   value="<?php echo isset($_POST['item_name']) ? escape_html($_POST['item_name']) : ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="paper" <?php echo (isset($_POST['category']) && $_POST['category'] === 'paper') ? 'selected' : ''; ?>>Paper</option>
                                <option value="ink" <?php echo (isset($_POST['category']) && $_POST['category'] === 'ink') ? 'selected' : ''; ?>>Ink</option>
                                <option value="toner" <?php echo (isset($_POST['category']) && $_POST['category'] === 'toner') ? 'selected' : ''; ?>>Toner</option>
                                <option value="other" <?php echo (isset($_POST['category']) && $_POST['category'] === 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="<?php echo isset($_POST['quantity']) ? $_POST['quantity'] : '0'; ?>" 
                                   step="0.01" min="0" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit" name="unit" 
                                   value="<?php echo isset($_POST['unit']) ? escape_html($_POST['unit']) : 'piece'; ?>" 
                                   placeholder="e.g., piece, sheets, bottle" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="min_stock_level" class="form-label">Min Stock Level <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="min_stock_level" name="min_stock_level" 
                                   value="<?php echo isset($_POST['min_stock_level']) ? $_POST['min_stock_level'] : '10'; ?>" 
                                   step="0.01" min="0" required>
                            <small class="text-muted">Alert when stock falls below this level</small>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="inventory.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
