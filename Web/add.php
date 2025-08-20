<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Cliente</title>
</head>
<body>
    <form method="post" name="cliente" action="mostrar.php">
        <label>Nome</label>
        <input type="text" name="nome" maxlength="150">

        <label>CNPJ</label>
        <input type="text" name="cnpj" maxlength="15">

        <input type="submit" name="enviar" value="Enviar">
    </form>
</body>
</html>