<?php
declare(strict_types=1);

/**
 * Contact form handler for Tanzania Self Drive Guide.
 * Expects POST fields: name, email, message.
 */

const RECIPIENT_EMAIL = 'info@tanzaniaselfdriveguide.com';
const REDIRECT_OK = '/contact?sent=1';
const REDIRECT_ERR = '/contact?error=1';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact', true, 303);
    exit;
}

$name = trim((string) filter_input(INPUT_POST, 'name', FILTER_DEFAULT));
$email = trim((string) filter_input(INPUT_POST, 'email', FILTER_DEFAULT));
$message = trim((string) filter_input(INPUT_POST, 'message', FILTER_DEFAULT));

// Honeypot for basic bots (leave field empty in the form if added later).
$honeypot = trim((string) filter_input(INPUT_POST, 'website', FILTER_DEFAULT));
if ($honeypot !== '') {
    header('Location: ' . REDIRECT_OK, true, 303);
    exit;
}

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . REDIRECT_ERR, true, 303);
    exit;
}

$name = preg_replace("/[\r\n]+/", ' ', $name) ?? $name;
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$message = strip_tags($message);

$subject = 'Tanzania Self Drive Guide — website enquiry';
$body = "Name: {$name}\n";
$body .= "Email: {$email}\n\n";
$body .= "Message:\n{$message}\n";

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Tanzania Self Drive Guide <noreply@tanzaniaselfdriveguide.com>',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
];

$sent = @mail(RECIPIENT_EMAIL, $subject, $body, implode("\r\n", $headers));

header('Location: ' . ($sent ? REDIRECT_OK : REDIRECT_ERR), true, 303);
exit;