<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Contato - SAC</title>
</head>
<body>
    <h2>Formulário de Contato - SAC</h2>
    <form action="exercicio3/submit.php" method="POST">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required maxlength="100"><br><br>

        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" required maxlength="100"><br><br>

        <label for="assunto">Assunto:</label><br>
        <input type="text" id="assunto" name="assunto" required maxlength="150"><br><br>

        <label for="mensagem">Mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" required maxlength="2000"></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>