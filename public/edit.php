<?php 
require_once __DIR__ . "/../config/database.php"; 

$id = $_GET['id']; 

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$id]); 
$contact = $stmt->fetch(); 

if (!$contact) {
    echo "Contato não encontrado"; 
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Contato</title>

<!-- IMPORTAÇÃO DO CSS -->
<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<header>
    <h2>Sistema de Contatos</h2>
</header>

<div class="container">

<h1>Editar Contato</h1>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $contact['id'] ?>">

<label>Nome</label><br>
<input type="text" name="name" value="<?= $contact['name'] ?>" required><br><br>

<label>Telefone</label><br>
<input type="text" name="phone" value="<?= $contact['phone'] ?>" required><br><br>

<label>Email</label><br>
<input type="email" name="email" value="<?= $contact['email'] ?>" required><br><br>

<button type="submit">Atualizar</button>

</form>

<br>

<a href="index.php">Voltar</a>

</div>

<footer>
    <p>RikelmyF © 2024</p>
    <p>Contato: rikelmyfellipy57@gmail.com</p>
</footer>

</body>
</html>

