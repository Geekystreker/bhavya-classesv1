<?php
// Basic enquiry handler for Bhavya Classes contact form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$studentClass = trim($_POST['student_class'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

$isValidClass = in_array($studentClass, ['6', '7', '8', '9', '10'], true);
$isValidPhone = (bool) preg_match('/^[0-9]{10}$/', $phone);

if ($name === '' || !$isValidClass || !$isValidPhone) {
    header('Location: ../contact.php?status=invalid');
    exit;
}

$entry = "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
$entry .= "Name: " . $name . PHP_EOL;
$entry .= "Class: " . $studentClass . PHP_EOL;
$entry .= "Phone: " . $phone . PHP_EOL;
$entry .= "Message: " . ($message !== '' ? $message : 'N/A') . PHP_EOL;
$entry .= str_repeat('-', 36) . PHP_EOL;

$filePath = __DIR__ . '/../enquiries.txt';
$saved = @file_put_contents($filePath, $entry, FILE_APPEND | LOCK_EX);

if ($saved === false) {
    header('Location: ../contact.php?status=error');
    exit;
}

header('Location: ../contact.php?status=success');
exit;
