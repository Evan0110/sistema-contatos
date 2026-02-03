<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/validators.php";

$id = $_POST['id'];

$errors = validateContact($_POST);

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red'>$error</p>";
    }
    echo "<a href='edit.php?id=$id'>Voltar</a>";
    exit;
}

// Sanitização
$name  = htmlspecialchars(trim($_POST['name']));
$phone = htmlspecialchars(trim($_POST['phone']));
$email = htmlspecialchars(trim($_POST['email']));

$stmt = $pdo->prepare(
    "UPDATE contacts SET name=?, phone=?, email=? WHERE id=?"
);

$stmt->execute([$name, $phone, $email, $id]);

header("Location: index.php");
exit;

