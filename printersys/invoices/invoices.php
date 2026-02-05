<?php
$page_title = 'Invoices';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

// Get filter parameters
$payment_filter = isset($_GET['payment']) ? sanitize_input($_GET['payment']) : '';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query
$query = "SELECT i.*, o.order_number, c.name as customer_name 
          FROM invoices i 
          JOIN orders o ON i.order_id = o.id 
          JOIN customers c ON o.customer_id = c.id 
          WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (i.invoice_number LIKE '%$search%' OR c.name LIKE '%$search%')";
}

$query .= " ORDER BY i.created_at DESC";

$result = $conn->query($query);
$invoices = $result->fetch_all(MYSQLI_ASSOC);

// Get flash message
$flash = get_flash_message();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-receipt"></i> Invoices</h2>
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
                    <div class="col-md-4">
                        <form method="GET" action="">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by invoice number or customer..." 
                                       value="<?php echo escape_html($search); ?>">
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Invoices Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Invoice Date</th>
                                <th>Subtotal</th>
                                <th>Tax (<?php echo TAX_PERCENTAGE; ?>%)</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($invoices) > 0): ?>
                                <?php foreach ($invoices as $invoice): ?>
                                <tr>
                                    <td><strong><?php echo escape_html($invoice['invoice_number']); ?></strong></td>
                                    <td><?php echo escape_html($invoice['order_number']); ?></td>
                                    <td><?php echo escape_html($invoice['customer_name']); ?></td>
                                    <td><?php echo format_date($invoice['invoice_date']); ?></td>
                                    <td><?php echo format_currency($invoice['subtotal']); ?></td>
                                    <td><?php echo format_currency($invoice['tax_amount']); ?></td>
                                    <td><strong><?php echo format_currency($invoice['total_amount']); ?></strong></td>
                                    <td class="action-buttons">
                                        <a href="view_invoice.php?id=<?php echo $invoice['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="download_invoice.php?id=<?php echo $invoice['id']; ?>" 
                                           class="btn btn-sm btn-success" title="Download PDF">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No invoices found</td>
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
