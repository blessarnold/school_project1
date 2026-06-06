// File: api/contact-form.php
// Contact Form Handler API

<?php
header('Content-Type: application/json');
require_once '../config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security validation failed']);
    exit;
}

// Collect and validate form data
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');
$category = sanitize($_POST['category'] ?? 'general');

// Validation
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters';
}

if (empty($email) || !validate_email($email)) {
    $errors[] = 'Valid email is required';
}

if (empty($subject) || strlen($subject) < 3) {
    $errors[] = 'Subject must be at least 3 characters';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $errors
    ]);
    exit;
}

// Check for spam (simple rate limiting)
$ip = $_SERVER['REMOTE_ADDR'];
$recentQuery = "SELECT COUNT(*) as count FROM contact_submissions 
               WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
$stmt = $conn->prepare($recentQuery);
$stmt->bind_param("s", $ip);
$stmt->execute();
$result = $stmt->get_result();
$recentCount = $result->fetch_assoc()['count'];

if ($recentCount > 5) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'Too many submissions. Please try again later.'
    ]);
    exit;
}

// Insert into database
$user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
$insertQuery = "INSERT INTO contact_submissions (name, email, phone, subject, message, category, ip_address, user_agent, status) 
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new')";

$stmt = $conn->prepare($insertQuery);
$stmt->bind_param("ssssssss", $name, $email, $phone, $subject, $message, $category, $ip, $user_agent);

if ($stmt->execute()) {
    // Send confirmation email (optional)
    $to = $email;
    $subject_email = "We received your message - St. Lawrence S.S";
    $message_email = "Dear $name,\n\n";
    $message_email .= "Thank you for contacting St. Lawrence Secondary School.\n\n";
    $message_email .= "We have received your message and will get back to you within 24 hours.\n\n";
    $message_email .= "Your Message:\n$message\n\n";
    $message_email .= "Best regards,\nSt. Lawrence S.S\n";
    
    $headers = "From: " . MAIL_FROM . "\r\n";
    $headers .= "Reply-To: " . MAIL_FROM . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Uncomment to enable email sending
    // mail($to, $subject_email, $message_email, $headers);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Your message has been sent successfully. We will respond shortly.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing your request. Please try again.'
    ]);
}

$stmt->close();
?>
