<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

// Vérification
$required = ['firstName','lastName','email','phone','country','service','message'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        header('Location: ../public/contact.php?error=1');
        exit;
    }
}

// Nettoyage
$firstName = trim($_POST['firstName']);
$lastName  = trim($_POST['lastName']);
$email     = trim($_POST['email']);
$phone     = trim($_POST['phone']);
$country   = trim($_POST['country']);
$service   = trim($_POST['service']);
$message   = trim($_POST['message']);

$studentName = $firstName . ' ' . $lastName;

$stmt = $pdo->prepare("
    INSERT INTO applications
    (student_name, first_name, last_name, email, phone, country, service, message)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $studentName,
    $firstName,
    $lastName,
    $email,
    $phone,
    $country,
    $service,
    $message
]);

header('Location: ../public/contact.php?success=1');
exit;
