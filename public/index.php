<?php
require_once __DIR__ . "/../config/database.php";

/* BUSCA */
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM contacts");
}

$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de Contatos</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header>
    <h2>Sistema de Contatos</h2>
</header>

<div class="container">

<form method="GET">
    <input type="text" name="search" placeholder="Buscar por nome" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Buscar</button>
</form>

<br>

<a href="create.php">Novo Contato</a>

<br><br>

<table border="1">
<tr>
    <th>Nome</th>
    <th>Telefone</th>
    <th>Email</th>
    <th>Ações</th>
</tr>

<?php foreach ($contacts as $c): ?>
<tr>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td><?= htmlspecialchars($c['phone']) ?></td>
    <td><?= htmlspecialchars($c['email']) ?></td>
    <td>
        <a href="edit.php?id=<?= $c['id'] ?>">Editar</a> |
        <a href="delete.php?id=<?= $c['id'] ?>" 
           onclick="return confirm('Deseja excluir?')">
           Excluir
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>

<footer>
    <p>RikelmyF © 2024</p>
    <p>Contato: rikelmyfellipy57@gmail.com</p>
</footer>


</body>
</html>

