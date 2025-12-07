<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}

// ===== CONFIG =====
$to = "info@digitalmoney.co.ug"; // Your company email
$subject = "New Inquiry from Digital Money Website";
$recaptcha_secret = "YOUR_RECAPTCHA_SECRET_KEY"; // from Google reCAPTCHA admin
// ==================

// Sanitize inputs
$name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
$email   = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
$message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$token   = $_POST['g-recaptcha-response'] ?? '';

if (!$name || !$email || !$message) {
    echo "<script>alert('Please fill in all fields correctly.'); window.history.back();</script>";
    exit;
}

// Verify reCAPTCHA with Google
$verify_url = "https://www.google.com/recaptcha/api/siteverify";
$post_data = http_build_query([
    'secret'   => $recaptcha_secret,
    'response' => $token,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null
]);

$ch = curl_init($verify_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $post_data,
    CURLOPT_TIMEOUT => 10
]);
$verify_response = curl_exec($ch);
$curl_err = curl_error($ch);
curl_close($ch);

if ($verify_response === false) {
    echo "<script>alert('reCAPTCHA verification failed: " . addslashes($curl_err) . "'); window.history.back();</script>";
    exit;
}

$decoded = json_decode($verify_response, true);
if (!($decoded['success'] ?? false)) {
    echo "<script>alert('reCAPTCHA failed. Please try again.'); window.history.back();</script>";
    exit;
}

// Build email
$body = "Name: {$name}\nEmail: {$email}\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n\nMessage:\n{$message}\n";
$headers = "From: no-reply@digitalmoney.co.ug\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    echo "<script>alert('Message sent successfully! We will get back to you shortly.'); window.location.href='index.html#contact';</script>";
} else {
    echo "<script>alert('Sorry, your message could not be sent. Please try again later.'); window.history.back();</script>";
}
