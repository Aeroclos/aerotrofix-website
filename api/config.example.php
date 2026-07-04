<?php
/**
 * Email Configuration
 * Copy this file to config.php and update with your settings
 */

// Recipient email for demo requests
define('RECIPIENT_EMAIL', 'hello@aerotrofix.com');

// Sender email (from address)
define('SENDER_EMAIL', 'noreply@aerotrofix.com');

// SMTP settings (optional - for using PHP mail or external SMTP)
define('SMTP_HOST', 'smtp.gmail.com'); // or your SMTP server
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_ENCRYPTION', 'tls'); // 'ssl' or 'tls'

// Use SMTP (set to true to use SMTP instead of mail())
define('USE_SMTP', false);

// Enable logging
define('ENABLE_LOGGING', true);
define('LOG_FILE', __DIR__ . '/logs/email.log');
?>
