<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO applications 
        (student_name, first_name, last_name, email, phone, country, service, message)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['firstName'].' '.$_POST['lastName'],
        $_POST['firstName'],
        $_POST['lastName'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['country'],
        $_POST['service'],
        $_POST['message']
    ]);

    header("Location: ../public/contact.php?success=1");
    exit;
}
