<?php
$page_title = 'View Invoice';
require_once '../includes/auth_check.php';
require_once '../includes/header.php';

$invoice_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get invoice details
$stmt = $conn->prepare("SELECT i.*, o.order_number, o.order_date, o.customer_id, c.name as customer_name, 
                        c.phone as customer_phone, c.email as customer_email, c.address as customer_address, c.city as customer_city
                        FROM invoices i 
                        JOIN orders o ON i.order_id = o.id 
                        JOIN customers c ON o.customer_id = c.id 
                        WHERE i.id = ?");
$stmt->bind_param("i", $invoice_id);
$stmt->execute();
$invoice = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$invoice) {
    set_flash_message('Invoice not found.', 'danger');
    redirect(BASE_URL . 'invoices/invoices.php');
}

// Get order items
$order_items = get_order_items($conn, $invoice['order_id']);

// Get company settings
$settings_query = $conn->query("SELECT * FROM system_settings");
$settings = [];
while ($row = $settings_query->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="row no-print">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-receipt"></i> Invoice</h2>
            <div>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print
                </button>
                <a href="download_invoice.php?id=<?php echo $invoice_id; ?>" class="btn btn-success">
                    <i class="bi bi-download"></i> Download PDF
                </a>
                <a href="invoices.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card" id="invoiceContent">
            <div class="card-body p-5">
                <!-- Invoice Header -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h2 class="text-primary"><i class="bi bi-printer-fill"></i> <?php echo $settings['company_name'] ?? 'Print Perfect Solutions'; ?></h2>
                        <p class="mb-1"><?php echo $settings['company_address'] ?? ''; ?></p>
                        <p class="mb-1"><i class="bi bi-telephone"></i> <?php echo $settings['company_phone'] ?? ''; ?></p>
                        <p class="mb-1"><i class="bi bi-envelope"></i> <?php echo $settings['company_email'] ?? ''; ?></p>
                        <?php if (isset($settings['gst_number'])): ?>
                        <p class="mb-0"><strong>GSTIN:</strong> <?php echo $settings['gst_number']; ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h3 class="text-uppercase">INVOICE</h3>
                        <p class="mb-1"><strong>Invoice #:</strong> <?php echo escape_html($invoice['invoice_number']); ?></p>
                        <p class="mb-1"><strong>Invoice Date:</strong> <?php echo format_date($invoice['invoice_date']); ?></p>
                        <p class="mb-0"><strong>Order #:</strong> <?php echo escape_html($invoice['order_number']); ?></p>
                    </div>
                </div>
                
                <hr>
                
                <!-- Customer Details -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Bill To:</h5>
                        <p class="mb-1"><strong><?php echo escape_html($invoice['customer_name']); ?></strong></p>
                        <p class="mb-1"><?php echo escape_html($invoice['customer_address']); ?></p>
                        <?php if ($invoice['customer_city']): ?>
                        <p class="mb-1"><?php echo escape_html($invoice['customer_city']); ?></p>
                        <?php endif; ?>
                        <p class="mb-1"><i class="bi bi-telephone"></i> <?php echo escape_html($invoice['customer_phone']); ?></p>
                        <?php if ($invoice['customer_email']): ?>
                        <p class="mb-0"><i class="bi bi-envelope"></i> <?php echo escape_html($invoice['customer_email']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Invoice Items -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Size</th>
                                <th>Paper Type</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $item_no = 1; ?>
                            <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td><?php echo $item_no++; ?></td>
                                <td><?php echo escape_html($item['service_name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo escape_html($item['size']); ?></td>
                                <td><?php echo escape_html($item['paper_type']); ?></td>
                                <td class="text-end"><?php echo format_currency($item['unit_price']); ?></td>
                                <td class="text-end"><?php echo format_currency($item['subtotal']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Invoice Totals -->
                <div class="row">
                    <div class="col-md-6">
                        <?php if ($invoice['notes']): ?>
                        <div class="alert alert-info">
                            <strong>Notes:</strong><br>
                            <?php echo nl2br(escape_html($invoice['notes'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end" width="150"><?php echo format_currency($invoice['subtotal']); ?></td>
                            </tr>
                            <tr>
                                <td class="text-end"><strong>GST (<?php echo $invoice['tax_percentage']; ?>%):</strong></td>
                                <td class="text-end"><?php echo format_currency($invoice['tax_amount']); ?></td>
                            </tr>
                            <tr class="table-light">
                                <td class="text-end"><h5><strong>Total Amount:</strong></h5></td>
                                <td class="text-end"><h5><strong><?php echo format_currency($invoice['total_amount']); ?></strong></h5></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <!-- Footer -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="mb-1"><strong>Thank you for your business!</strong></p>
                        <p class="text-muted small">This is a computer-generated invoice and does not require a signature.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
