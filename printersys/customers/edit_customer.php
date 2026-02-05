<?php
$page_title = 'Edit Customer';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$errors = [];
$customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get customer details
$customer = get_customer_by_id($conn, $customer_id);

if (!$customer) {
    set_flash_message('Customer not found.', 'danger');
    redirect(BASE_URL . 'customers/customers.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $phone = sanitize_input($_POST['phone']);
    $email = sanitize_input($_POST['email']);
    $address = sanitize_input($_POST['address']);
    $city = sanitize_input($_POST['city']);
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Customer name is required.';
    }
    
    if (empty($phone)) {
        $errors[] = 'Phone number is required.';
    } elseif (!validate_phone($phone)) {
        $errors[] = 'Invalid phone number format.';
    }
    
    if (!empty($email) && !validate_email($email)) {
        $errors[] = 'Invalid email format.';
    }
    
    // Check if phone already exists (excluding current customer)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM customers WHERE phone = ? AND id != ?");
        $stmt->bind_param("si", $phone, $customer_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'A customer with this phone number already exists.';
        }
        $stmt->close();
    }
    
    // Update customer
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE customers SET name = ?, phone = ?, email = ?, address = ?, city = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $name, $phone, $email, $address, $city, $customer_id);
        
        if ($stmt->execute()) {
            set_flash_message('Customer updated successfully!', 'success');
            redirect(BASE_URL . 'customers/customers.php');
        } else {
            $errors[] = 'Failed to update customer. Please try again.';
        }
        $stmt->close();
    }
} else {
    // Pre-fill form with existing data
    $_POST = $customer;
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-pencil"></i> Edit Customer</h2>
            <a href="customers.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Customers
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
                            <label for="name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo escape_html($_POST['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo escape_html($_POST['phone']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo escape_html($_POST['email']); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" 
                                   value="<?php echo escape_html($_POST['city']); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?php echo escape_html($_POST['address']); ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="customers.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
