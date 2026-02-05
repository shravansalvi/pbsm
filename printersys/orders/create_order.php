<?php
$page_title = 'Create Order';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$errors = [];

// Get customers and services
$customers = $conn->query("SELECT id, name, phone FROM customers WHERE status = 'active' ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$services = $conn->query("SELECT * FROM services WHERE status = 'active' ORDER BY category, service_name")->fetch_all(MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id']);
    $order_date = sanitize_input($_POST['order_date']);
    $delivery_date = sanitize_input($_POST['delivery_date']);
    $notes = sanitize_input($_POST['notes']);
    $items = isset($_POST['items']) ? $_POST['items'] : [];
    
    // Validation
    if ($customer_id <= 0) {
        $errors[] = 'Please select a customer.';
    }
    
    if (empty($order_date)) {
        $errors[] = 'Order date is required.';
    }
    
    if (empty($items)) {
        $errors[] = 'Please add at least one item to the order.';
    }
    
    // Calculate total
    $total_amount = 0;
    foreach ($items as $item) {
        if (!empty($item['service_id']) && $item['quantity'] > 0) {
            $total_amount += floatval($item['subtotal']);
        }
    }
    
    if ($total_amount <= 0) {
        $errors[] = 'Order total must be greater than zero.';
    }
    
    // Create order
    if (empty($errors)) {
        $conn->begin_transaction();
        
        try {
            // Generate order number
            $order_number = generate_order_number($conn);
            
            // Insert order
            $stmt = $conn->prepare("INSERT INTO orders (order_number, customer_id, order_date, delivery_date, total_amount, created_by, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissdis", $order_number, $customer_id, $order_date, $delivery_date, $total_amount, $_SESSION['user_id'], $notes);
            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();
            
            // Insert order items
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, service_id, quantity, size, paper_type, unit_price, subtotal, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            foreach ($items as $item) {
                if (!empty($item['service_id']) && $item['quantity'] > 0) {
                    $service_id = intval($item['service_id']);
                    $quantity = intval($item['quantity']);
                    $size = sanitize_input($item['size']);
                    $paper_type = sanitize_input($item['paper_type']);
                    $unit_price = floatval($item['unit_price']);
                    $subtotal = floatval($item['subtotal']);
                    $item_notes = sanitize_input($item['notes']);
                    
                    $stmt->bind_param("iiissdds", $order_id, $service_id, $quantity, $size, $paper_type, $unit_price, $subtotal, $item_notes);
                    $stmt->execute();
                }
            }
            $stmt->close();
            
            // Track employee order
            $stmt = $conn->prepare("INSERT INTO employee_orders (employee_id, order_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $_SESSION['user_id'], $order_id);
            $stmt->execute();
            $stmt->close();
            
            $conn->commit();
            
            set_flash_message('Order created successfully!', 'success');
            redirect(BASE_URL . 'orders/view_order.php?id=' . $order_id);
            
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Failed to create order: ' . $e->getMessage();
        }
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-circle"></i> Create Order</h2>
            <a href="orders.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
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
                
                <form method="POST" action="" id="orderForm">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>" <?php echo (isset($_POST['customer_id']) && $_POST['customer_id'] == $customer['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape_html($customer['name']) . ' - ' . escape_html($customer['phone']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">
                                <a href="../customers/add_customer.php" target="_blank">+ Add New Customer</a>
                            </small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="order_date" class="form-label">Order Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="order_date" name="order_date" 
                                   value="<?php echo isset($_POST['order_date']) ? $_POST['order_date'] : date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="delivery_date" class="form-label">Delivery Date</label>
                            <input type="date" class="form-control" id="delivery_date" name="delivery_date" 
                                   value="<?php echo isset($_POST['delivery_date']) ? $_POST['delivery_date'] : ''; ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Order Items</h5>
                    
                    <div id="orderItems">
                        <div class="order-item-row mb-3 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Service <span class="text-danger">*</span></label>
                                    <select class="form-select service-select" name="items[0][service_id]" required>
                                        <option value="">Select Service</option>
                                        <?php 
                                        $current_category = '';
                                        foreach ($services as $service): 
                                            if ($current_category !== $service['category']) {
                                                if ($current_category !== '') echo '</optgroup>';
                                                echo '<optgroup label="' . ucfirst($service['category']) . '">';
                                                $current_category = $service['category'];
                                            }
                                        ?>
                                        <option value="<?php echo $service['id']; ?>" data-price="<?php echo $service['base_price']; ?>" data-unit="<?php echo $service['unit']; ?>">
                                            <?php echo escape_html($service['service_name']) . ' - ' . format_currency($service['base_price']) . '/' . $service['unit']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                        <?php if ($current_category !== '') echo '</optgroup>'; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control quantity-input" name="items[0][quantity]" min="1" value="1" required>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Size</label>
                                    <input type="text" class="form-control" name="items[0][size]" placeholder="e.g., A4">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Paper Type</label>
                                    <input type="text" class="form-control" name="items[0][paper_type]" placeholder="e.g., Glossy">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Unit Price</label>
                                    <input type="number" class="form-control unit-price-input" name="items[0][unit_price]" step="0.01" readonly>
                                </div>
                                
                                <div class="col-md-1">
                                    <label class="form-label">Subtotal</label>
                                    <input type="number" class="form-control subtotal-input" name="items[0][subtotal]" step="0.01" readonly>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-11">
                                    <input type="text" class="form-control" name="items[0][notes]" placeholder="Item notes (optional)">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-item" style="display:none;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-success btn-sm mb-3" id="addItemBtn">
                        <i class="bi bi-plus"></i> Add Another Item
                    </button>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <label for="notes" class="form-label">Order Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo isset($_POST['notes']) ? escape_html($_POST['notes']) : ''; ?></textarea>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5>Order Total</h5>
                                    <h2 class="text-primary" id="orderTotal">₹0.00</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="orders.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Create Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let itemIndex = 1;

// Add new item row
document.getElementById('addItemBtn').addEventListener('click', function() {
    const container = document.getElementById('orderItems');
    const newRow = container.querySelector('.order-item-row').cloneNode(true);
    
    // Update name attributes
    newRow.querySelectorAll('input, select').forEach(input => {
        const name = input.getAttribute('name');
        if (name) {
            input.setAttribute('name', name.replace('[0]', '[' + itemIndex + ']'));
        }
        if (input.type !== 'button') {
            input.value = '';
        }
    });
    
    // Show remove button
    newRow.querySelector('.remove-item').style.display = 'block';
    
    container.appendChild(newRow);
    itemIndex++;
    
    attachItemEventListeners(newRow);
});

// Remove item row
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        e.target.closest('.order-item-row').remove();
        calculateTotal();
    }
});

// Calculate price for each item
function attachItemEventListeners(row) {
    const serviceSelect = row.querySelector('.service-select');
    const quantityInput = row.querySelector('.quantity-input');
    const unitPriceInput = row.querySelector('.unit-price-input');
    const subtotalInput = row.querySelector('.subtotal-input');
    
    function calculateItemPrice() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const basePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        
        unitPriceInput.value = basePrice.toFixed(2);
        const subtotal = basePrice * quantity;
        subtotalInput.value = subtotal.toFixed(2);
        
        calculateTotal();
    }
    
    serviceSelect.addEventListener('change', calculateItemPrice);
    quantityInput.addEventListener('input', calculateItemPrice);
}

// Calculate order total
function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-input').forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('orderTotal').textContent = '₹' + total.toFixed(2);
}

// Attach listeners to first row
attachItemEventListeners(document.querySelector('.order-item-row'));
</script>

<?php require_once '../includes/footer.php'; ?>
