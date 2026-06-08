<?php
/**
 * Password Hash Generator
 * Run this file to generate a password hash for the admin user
 * Usage: php generate_password.php
 */

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n\n";
echo "SQL Update Query:\n";
echo "UPDATE users SET password = '" . $hash . "' WHERE username = 'admin';\n";
