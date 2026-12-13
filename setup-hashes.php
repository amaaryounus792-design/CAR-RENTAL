<?php
/**
 * ONE-TIME SETUP SCRIPT
 * Visit: http://localhost/car-rental/setup-hashes.php
 * Then DELETE this file after use.
 */
header('Content-Type: text/plain');
echo "Admin password hash (Ammar):\n";
echo password_hash('Ammar', PASSWORD_DEFAULT) . "\n\n";
echo "Demo customer hash (Password123):\n";
echo password_hash('Password123', PASSWORD_DEFAULT) . "\n";