<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/validators.php";

$errors = validateContact($_POST);

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red'>$error</p>";
    }
    echo "<a href='create.php'>Voltar</a>";
    exit;
}

// Sanitização
$name  = htmlspecialchars(trim($_POST['name']));
$phone = htmlspecialchars(trim($_POST['phone']));
$email = htmlspecialchars(trim($_POST['email']));

$stmt = $pdo->prepare(
    "INSERT INTO contacts (name, phone, email) VALUES (?, ?, ?)"
);

$stmt->execute([$name, $phone, $email]);

header("Location: index.php");
exit;

