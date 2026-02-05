<?php
require_once '../includes/auth_check.php';
require_once '../config/config.php';

$invoice_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get invoice details
$stmt = $conn->prepare("SELECT i.*, o.order_number, o.order_date, c.name as customer_name, 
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
    die('Invoice not found');
}

// Get order items
$order_items = get_order_items($conn, $invoice['order_id']);

// Get company settings
$settings_query = $conn->query("SELECT * FROM system_settings");
$settings = [];
while ($row = $settings_query->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Include TCPDF library
require_once __DIR__ . '/../vendor/tcpdf/tcpdf.php';

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('Printer Management System');
$pdf->SetAuthor($settings['company_name'] ?? 'Print Perfect Solutions');
$pdf->SetTitle('Invoice ' . $invoice['invoice_number']);
$pdf->SetSubject('Invoice');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Set margins
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Company Header
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(74, 144, 226);
$pdf->Cell(0, 10, $settings['company_name'] ?? 'Print Perfect Solutions', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, $settings['company_address'] ?? '', 0, 1, 'L');
$pdf->Cell(0, 5, 'Phone: ' . ($settings['company_phone'] ?? ''), 0, 1, 'L');
$pdf->Cell(0, 5, 'Email: ' . ($settings['company_email'] ?? ''), 0, 1, 'L');
if (isset($settings['gst_number'])) {
    $pdf->Cell(0, 5, 'GSTIN: ' . $settings['gst_number'], 0, 1, 'L');
}

$pdf->Ln(5);

// Invoice Title and Details
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'INVOICE', 0, 1, 'R');

$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 5, 'Invoice #: ' . $invoice['invoice_number'], 0, 1, 'R');
$pdf->Cell(0, 5, 'Invoice Date: ' . format_date($invoice['invoice_date']), 0, 1, 'R');
$pdf->Cell(0, 5, 'Order #: ' . $invoice['order_number'], 0, 1, 'R');

$pdf->Ln(10);

// Customer Details
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(0, 6, 'Bill To:', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 5, $invoice['customer_name'], 0, 1, 'L');
if ($invoice['customer_address']) {
    $pdf->Cell(0, 5, $invoice['customer_address'], 0, 1, 'L');
}
if ($invoice['customer_city']) {
    $pdf->Cell(0, 5, $invoice['customer_city'], 0, 1, 'L');
}
$pdf->Cell(0, 5, 'Phone: ' . $invoice['customer_phone'], 0, 1, 'L');
if ($invoice['customer_email']) {
    $pdf->Cell(0, 5, 'Email: ' . $invoice['customer_email'], 0, 1, 'L');
}

$pdf->Ln(10);

// Items Table
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(240, 240, 240);

// Table Header
$pdf->Cell(10, 7, '#', 1, 0, 'C', true);
$pdf->Cell(60, 7, 'Description', 1, 0, 'L', true);
$pdf->Cell(20, 7, 'Qty', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Size', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Paper Type', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Unit Price', 1, 0, 'R', true);
$pdf->Cell(25, 7, 'Amount', 1, 1, 'R', true);

// Table Body
$pdf->SetFont('helvetica', '', 9);
$item_no = 1;
foreach ($order_items as $item) {
    $pdf->Cell(10, 6, $item_no++, 1, 0, 'C');
    $pdf->Cell(60, 6, $item['service_name'], 1, 0, 'L');
    $pdf->Cell(20, 6, $item['quantity'], 1, 0, 'C');
    $pdf->Cell(25, 6, $item['size'], 1, 0, 'C');
    $pdf->Cell(30, 6, $item['paper_type'], 1, 0, 'C');
    $pdf->Cell(25, 6, format_currency($item['unit_price']), 1, 0, 'R');
    $pdf->Cell(25, 6, format_currency($item['subtotal']), 1, 1, 'R');
}

$pdf->Ln(5);

// Totals
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(150, 6, 'Subtotal:', 0, 0, 'R');
$pdf->Cell(45, 6, format_currency($invoice['subtotal']), 0, 1, 'R');

$pdf->Cell(150, 6, 'GST (' . $invoice['tax_percentage'] . '%):', 0, 0, 'R');
$pdf->Cell(45, 6, format_currency($invoice['tax_amount']), 0, 1, 'R');

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(150, 8, 'Total Amount:', 0, 0, 'R');
$pdf->Cell(45, 8, format_currency($invoice['total_amount']), 0, 1, 'R');

$pdf->Ln(15);

// Footer
$pdf->SetFont('helvetica', 'I', 9);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 5, 'Thank you for your business!', 0, 1, 'C');
$pdf->Cell(0, 5, 'This is a computer-generated invoice and does not require a signature.', 0, 1, 'C');

// Output PDF
$pdf->Output('Invoice_' . $invoice['invoice_number'] . '.pdf', 'D');
?>
