<?php
/**
 * Sends the website's form submissions to the company mailbox by SMTP.
 *
 * Called with fetch() from:
 *   contact-us.php  (form_type = contact)
 *   register.php    (form_type = register; the same data also goes to Google Forms)
 *
 * SMTP settings come from mail-config.php (see mail-config.sample.php).
 * Answers with JSON: {"ok": true|false, "message": "..."}
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function reply($ok, $message, $code = 200)
{
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

function field($name, $max = 200)
{
    $v = isset($_POST[$name]) ? trim((string) $_POST[$name]) : '';
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    return mb_substr($v, 0, $max);
}

function one_line($v)
{
    return trim(preg_replace('/\s+/', ' ', $v));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(false, 'Method not allowed.', 405);
}

// Only accept posts sent from this website's own pages.
$host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $h) {
    if (!empty($_SERVER[$h])) {
        $from = strtolower((string) parse_url($_SERVER[$h], PHP_URL_HOST));
        if ($from !== $host) {
            reply(false, 'Request not allowed.', 403);
        }
        break;
    }
}

// Spam trap: real visitors never see or fill the "website" field.
if (field('website') !== '') {
    reply(true, 'Thank you!');
}

// Limit each visitor (IP) to 5 emails every 10 minutes.
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/macvel-mail-' . hash('sha256', $ip . __DIR__);
$now = time();
$hits = [];
if (is_file($rateFile)) {
    $hits = array_filter(array_map('intval', explode(',', (string) @file_get_contents($rateFile))), function ($t) use ($now) {
        return $t > $now - 600;
    });
}
if (count($hits) >= 5) {
    reply(false, 'Too many messages. Please try again after some time or call us.', 429);
}

$type = field('form_type', 20);
$rows = [];      // label => value, shown in the email
$errors = [];

if ($type === 'contact') {
    $name    = one_line(field('name', 80));
    $phone   = preg_replace('/\D/', '', field('phone', 20));
    $email   = one_line(field('email', 120));
    $subject = one_line(field('subject', 60));
    $message = field('message', 3000);
    $allowedSubjects = ['Software Project', 'Mobile App', 'Training', 'Website / SEO', 'Other'];

    if (mb_strlen($name) < 2)                          $errors[] = 'name';
    if (!preg_match('/^[6-9]\d{9}$/', $phone))         $errors[] = 'phone';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))    $errors[] = 'email';
    if (!in_array($subject, $allowedSubjects, true))   $errors[] = 'subject';
    if (mb_strlen(trim($message)) < 10)                $errors[] = 'message';

    $rows = ['Name' => $name, 'Phone' => $phone, 'Email' => $email, 'Topic' => $subject, 'Message' => $message];
    $mailSubject = 'Website enquiry: ' . $subject . ' - ' . $name;
} elseif ($type === 'register') {
    $first   = one_line(field('firstname', 50));
    $last    = one_line(field('lastname', 50));
    $dob     = field('dob', 10);
    $age     = preg_replace('/\D/', '', field('age', 3));
    $email   = one_line(field('email', 120));
    $phone   = preg_replace('/\D/', '', field('phone', 20));
    $gender  = one_line(field('gender', 10));
    $course  = one_line(field('course', 40));
    $address = field('address', 300);
    $courses = ['Full Stack Developer', 'Data Science', 'Machine Learning'];

    if (!preg_match('/^[A-Za-z][A-Za-z.\s]*$/', $first))         $errors[] = 'firstname';
    if (!preg_match('/^[A-Za-z][A-Za-z.\s]*$/', $last))          $errors[] = 'lastname';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob))              $errors[] = 'dob';
    if ($age === '' || (int) $age < 10 || (int) $age > 99)       $errors[] = 'age';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))              $errors[] = 'email';
    if (!preg_match('/^[6-9]\d{9}$/', $phone))                   $errors[] = 'phone';
    if (!in_array($gender, ['Male', 'Female'], true))            $errors[] = 'gender';
    if (!in_array($course, $courses, true))                      $errors[] = 'course';
    if (mb_strlen(trim($address)) < 5)                           $errors[] = 'address';

    $name = $first . ' ' . $last;
    $rows = [
        'Name' => $name, 'Date of Birth' => $dob, 'Age' => $age, 'Gender' => $gender,
        'Course' => $course, 'Phone' => $phone, 'Email' => $email, 'Address' => $address,
    ];
    $mailSubject = 'New training registration: ' . $course . ' - ' . $name;
} else {
    reply(false, 'Unknown form.', 400);
}

if ($errors) {
    reply(false, 'Please check these fields: ' . implode(', ', $errors) . '.', 422);
}

// SMTP settings: prefer the copy outside public_html.
$config = null;
foreach ([dirname(__DIR__) . '/mail-config.php', __DIR__ . '/mail-config.php'] as $path) {
    if (is_file($path)) {
        $config = require $path;
        break;
    }
}
if (!is_array($config) || empty($config['password']) || strpos($config['password'], 'PUT-THE') === 0) {
    error_log('send-mail.php: mail-config.php is missing or not filled in');
    reply(false, 'Sorry, email is not available right now. Please call us on +91 94435 83356.', 500);
}

require __DIR__ . '/lib/PHPMailer/Exception.php';
require __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/lib/PHPMailer/SMTP.php';

// Email body: an HTML table plus a plain-text copy.
$html = '<h2 style="font-family:Arial,sans-serif;color:#004aad">' . htmlspecialchars($mailSubject) . '</h2>'
      . '<table cellpadding="8" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px">';
$text = $mailSubject . "\n\n";
foreach ($rows as $label => $value) {
    $html .= '<tr><th align="left" style="background:#f4f5f8;border:1px solid #e1e4ea">' . htmlspecialchars($label) . '</th>'
           . '<td style="border:1px solid #e1e4ea">' . nl2br(htmlspecialchars($value)) . '</td></tr>';
    $text .= $label . ': ' . $value . "\n";
}
$html .= '</table><p style="font-family:Arial,sans-serif;font-size:12px;color:#777">Sent from the macvelsoftware.com website.</p>';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = $config['host'];
    $mail->Port       = (int) $config['port'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['username'];
    $mail->Password   = $config['password'];
    $mail->SMTPSecure = ($config['secure'] ?? 'ssl') === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
    $mail->Timeout    = 20;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($config['from_email'], $config['from_name'] ?? 'Macvel Website');
    foreach ((array) $config['to'] as $to) {
        $mail->addAddress($to);
    }
    $mail->addReplyTo($email, $name);

    $mail->Subject = $mailSubject;
    $mail->isHTML(true);
    $mail->Body    = $html;
    $mail->AltBody = $text;
    $mail->send();
} catch (MailException $e) {
    error_log('send-mail.php: ' . $mail->ErrorInfo);
    reply(false, 'Sorry, we could not send your message. Please call us on +91 94435 83356.', 500);
}

$hits[] = $now;
@file_put_contents($rateFile, implode(',', $hits), LOCK_EX);

reply(true, $type === 'register'
    ? 'Thank you! Your registration was received. Our team will call you soon.'
    : 'Thank you! Your message was sent. We will get back to you soon.');
