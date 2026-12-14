<?php
declare(strict_types=1);

// Kopiér til korsgaard-private/contact.php UDEN FOR den offentlige webmappe.
// Alternativ placering vælges med miljøvariablen CONTACT_CONFIG.
return [
    'smtp_host' => 'websmtp.simply.com',
    'smtp_port' => 587,
    'smtp_username' => 'contact@korsgaardcopenhagen.dk',
    'smtp_password' => '', // Indsæt kun i den private kopi på serveren.
    'allowed_origins' => ['https://korsgaardcopenhagen.dk'],
    // Generér med: php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
    'rate_key' => '',
    'rate_directory' => __DIR__ . '/rate-limit',
];
