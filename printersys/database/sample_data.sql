-- Sample Data for Printer Business Management System
USE printer_management_system;

-- Insert default users (password: admin123)
-- Password hash generated using PHP password_hash() with PASSWORD_DEFAULT
INSERT INTO users (username, password, role, full_name, email, phone) VALUES
('admin', '$2y$10$cIb9x.7dkyJ5lQj9SLcePutBQNJSbWDDq7fKRXGDS8Xa1UEHHUuCu', 'admin', 'Admin User', 'admin@printshop.com', '9876543210'),
('staff1', '$2y$10$cIb9x.7dkyJ5lQj9SLcePutBQNJSbWDDq7fKRXGDS8Xa1UEHHUuCu', 'staff', 'John Doe', 'john@printshop.com', '9876543211'),
('staff2', '$2y$10$cIb9x.7dkyJ5lQj9SLcePutBQNJSbWDDq7fKRXGDS8Xa1UEHHUuCu', 'staff', 'Jane Smith', 'jane@printshop.com', '9876543212');


-- Insert sample customers
INSERT INTO customers (name, phone, email, address, city) VALUES
('Rajesh Kumar', '9123456789', 'rajesh@example.com', '123 MG Road', 'Mumbai'),
('Priya Sharma', '9234567890', 'priya@example.com', '456 Park Street', 'Delhi'),
('Amit Patel', '9345678901', 'amit@example.com', '789 Brigade Road', 'Bangalore'),
('Sneha Reddy', '9456789012', 'sneha@example.com', '321 Anna Salai', 'Chennai'),
('Vikram Singh', '9567890123', 'vikram@example.com', '654 FC Road', 'Pune'),
('Anita Desai', '9678901234', 'anita@example.com', '987 Park Avenue', 'Kolkata'),
('Rahul Mehta', '9789012345', 'rahul@example.com', '147 Residency Road', 'Hyderabad');

-- Insert print services
INSERT INTO services (service_name, description, base_price, unit, category) VALUES
('Black & White Printing', 'Standard B&W printing on A4 paper', 2.00, 'page', 'printing'),
('Color Printing', 'High quality color printing on A4 paper', 5.00, 'page', 'printing'),
('Banner Printing', 'Large format banner printing', 150.00, 'sq.ft', 'printing'),
('Flex Printing', 'Outdoor flex printing', 120.00, 'sq.ft', 'printing'),
('Lamination A4', 'A4 size lamination', 10.00, 'page', 'lamination'),
('Lamination A3', 'A3 size lamination', 20.00, 'page', 'lamination'),
('Spiral Binding', 'Spiral binding for documents', 30.00, 'book', 'binding'),
('Hard Binding', 'Professional hard cover binding', 150.00, 'book', 'binding'),
('Photocopying B&W', 'Black and white photocopying', 1.50, 'page', 'printing'),
('Photocopying Color', 'Color photocopying', 4.00, 'page', 'printing');

-- Insert inventory items
INSERT INTO inventory (item_name, category, quantity, unit, min_stock_level) VALUES
('A4 Paper (White)', 'paper', 5000, 'sheets', 1000),
('A3 Paper (White)', 'paper', 2000, 'sheets', 500),
('Color Paper (Assorted)', 'paper', 1500, 'sheets', 300),
('Black Toner Cartridge', 'toner', 15, 'piece', 5),
('Cyan Toner Cartridge', 'toner', 10, 'piece', 3),
('Magenta Toner Cartridge', 'toner', 10, 'piece', 3),
('Yellow Toner Cartridge', 'toner', 10, 'piece', 3),
('Black Ink Bottle', 'ink', 20, 'bottle', 5),
('Color Ink Set', 'ink', 15, 'set', 5),
('Lamination Film A4', 'other', 500, 'sheets', 100),
('Lamination Film A3', 'other', 300, 'sheets', 50),
('Spiral Binding Coils', 'other', 200, 'piece', 50),
('Binding Covers', 'other', 150, 'piece', 30);

-- Insert sample orders
INSERT INTO orders (order_number, customer_id, order_date, delivery_date, total_amount, status, payment_status, created_by, notes) VALUES
('ORD-2026-001', 1, '2026-02-01', '2026-02-03', 560.00, 'delivered', 'paid', 1, 'Urgent delivery required'),
('ORD-2026-002', 2, '2026-02-02', '2026-02-05', 1250.00, 'completed', 'paid', 2, 'Wedding invitation cards'),
('ORD-2026-003', 3, '2026-02-03', '2026-02-06', 3500.00, 'in_progress', 'partial', 1, 'Banner for shop opening'),
('ORD-2026-004', 4, '2026-02-04', '2026-02-07', 450.00, 'pending', 'unpaid', 2, 'Project report printing'),
('ORD-2026-005', 5, '2026-02-05', '2026-02-08', 2100.00, 'in_progress', 'unpaid', 1, 'Business cards and brochures');

-- Insert order items for the sample orders
INSERT INTO order_items (order_id, service_id, quantity, size, paper_type, unit_price, subtotal) VALUES
-- Order 1
(1, 2, 100, 'A4', 'Glossy', 5.00, 500.00),
(1, 5, 6, 'A4', 'Standard', 10.00, 60.00),
-- Order 2
(2, 2, 200, 'A4', 'Premium', 5.00, 1000.00),
(2, 7, 5, 'Standard', 'N/A', 30.00, 150.00),
(2, 5, 10, 'A4', 'Standard', 10.00, 100.00),
-- Order 3
(3, 3, 20, '4x6 ft', 'Vinyl', 150.00, 3000.00),
(3, 6, 25, 'A3', 'Standard', 20.00, 500.00),
-- Order 4
(4, 1, 150, 'A4', 'Standard', 2.00, 300.00),
(4, 7, 5, 'Standard', 'N/A', 30.00, 150.00),
-- Order 5
(5, 2, 300, 'A4', 'Premium', 5.00, 1500.00),
(5, 4, 5, '3x2 ft', 'Flex', 120.00, 600.00);

-- Insert invoices for completed/delivered orders
INSERT INTO invoices (invoice_number, order_id, invoice_date, subtotal, tax_percentage, tax_amount, total_amount, payment_method) VALUES
('INV-2026-001', 1, '2026-02-01', 560.00, 12.00, 67.20, 627.20, 'cash'),
('INV-2026-002', 2, '2026-02-02', 1250.00, 12.00, 150.00, 1400.00, 'upi');

-- Insert payments
INSERT INTO payments (invoice_id, payment_date, amount, payment_method, reference_number) VALUES
(1, '2026-02-01', 627.20, 'cash', 'CASH-001'),
(2, '2026-02-02', 1400.00, 'upi', 'UPI-20260202-123456');

-- Insert employee order tracking
INSERT INTO employee_orders (employee_id, order_id) VALUES
(1, 1),
(2, 2),
(1, 3),
(2, 4),
(1, 5);

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('company_name', 'Print Perfect Solutions', 'Company name for invoices and reports'),
('company_address', '123 Business Park, Main Road, City - 400001', 'Company address'),
('company_phone', '+91-9876543210', 'Company contact number'),
('company_email', 'info@printperfect.com', 'Company email'),
('gst_number', '27AABCU9603R1ZM', 'GST registration number'),
('tax_percentage', '12', 'Default GST/Tax percentage'),
('currency_symbol', '₹', 'Currency symbol'),
('invoice_prefix', 'INV', 'Invoice number prefix'),
('order_prefix', 'ORD', 'Order number prefix');
