<?php
/**
 * Password Hash Generator
 * Run this file once to generate correct password hashes
 */

// Password to hash
$password = 'admin123';

// Generate hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password\n";
echo "Hash: $hash\n\n";

echo "Copy this hash and use it in your database for the password column.\n";
?>
