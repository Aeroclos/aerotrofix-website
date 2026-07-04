<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$input || !isset($input['email']) || !isset($input['name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

// Sanitize inputs
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$organization = trim($input['organization'] ?? '');
$message = trim($input['message'] ?? '');

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email address']);
    exit;
}

// Email configuration
$to = 'hello@aerotrofix.com'; // Change this to your email
$subject = 'New Demo Request from ' . $name;

// Build email body
$emailBody = "
Name: {$name}
Email: {$email}
Organization: {$organization}

Message:
{$message}
";

// Email headers
$headers = "From: {$email}\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
try {
    $mailSent = mail($to, $subject, $emailBody, $headers);
    
    if (!$mailSent) {
        throw new Exception('Failed to send mail');
    }
    
    // Also send confirmation to user
    $confirmationSubject = 'We Received Your Demo Request - Aerotrofix';
    $confirmationBody = "Hi {$name},\n\nThank you for reaching out to Aerotrofix. We've received your demo request and our team will contact you shortly.\n\nBest regards,\nThe Aerotrofix Team";
    $confirmationHeaders = "From: hello@aerotrofix.com\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    
    mail($email, $confirmationSubject, $confirmationBody, $confirmationHeaders);
    
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to send email: ' . $e->getMessage()]);
}
?>
