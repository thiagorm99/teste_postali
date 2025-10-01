<?php
// Banco de dados
$host = 'localhost';
$db   = 'postali';
$user = 'root';
$pass = '1234';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo $e->getMessage();
    die("Erro ao conectar ao banco de dados.");
}

// função limpar e prevenir XSS
function clean_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Captura e limpa os dados de cada input
$nome = clean_input($_POST['nome'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$assunto = clean_input($_POST['assunto'] ?? '');
$mensagem = clean_input($_POST['mensagem'] ?? '');

// Validação
if (!$nome || !$email || !$assunto || !$mensagem) {
    die("Todos os campos são obrigatórios.");
}

// Preparando a query para evitar SQL Injection
$stmt = $pdo->prepare("INSERT INTO contatos (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
$stmt->execute([$nome, $email, $assunto, $mensagem]);

echo "Mensagem enviada com sucesso!";