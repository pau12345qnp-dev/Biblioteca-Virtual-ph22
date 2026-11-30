<?php
require_once "conexao.php";

$stmt = $pdo->prepare("UPDATE livros SET imagem = ''");
$stmt->execute();

echo "As capas foram removidas. Os livros continuam cadastrados.";
