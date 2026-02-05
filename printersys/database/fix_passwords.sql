-- Quick Fix: Update User Passwords
-- Run this if you already imported sample_data.sql with wrong passwords
-- This will update all user passwords to: admin123

USE printer_management_system;

UPDATE users SET password = '$2y$10$cIb9x.7dkyJ5lQj9SLcePutBQNJSbWDDq7fKRXGDS8Xa1UEHHUuCu' WHERE username IN ('admin', 'staff1', 'staff2');

SELECT username, role, 'Password updated to: admin123' as message FROM users WHERE username IN ('admin', 'staff1', 'staff2');
