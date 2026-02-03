<!DOCTYPE html>
 <html>
 <head>
	 <meta charset="UTF-8">
	 <title>Novo  Contato</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1>Cadastrar Contato</h1>

<form action="insert.php" method="POST">

	<label>Nome:</label><br>
	<input type="text" name="name" required><br><br> 
	
	<label>Telefone:</label><br> 
	<input type="text" name="phone"><br><br> 
	
	<label>Email:</label><br> 
	<input type="email" name="email"><br><br> 

	<button type="submit">Salvar</button>

</form> 
</body>
</html>
