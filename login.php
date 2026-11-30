<?php
session_start();

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Acesso inválido.");
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if (empty($email) || empty($senha)) {
    exit("Preencha todos os campos.");
}

try {
    $sql = "SELECT id, nome, email, senha
            FROM usuarios
            WHERE email = :email";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["email" => $email]);

    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario["senha"])) {

        // Regenera o ID da sessão
        session_regenerate_id(true);

        // Guarda os dados do usuário na sessão
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_email"] = $usuario["email"];

        // Redireciona para a biblioteca
        header("Location: livros.php");
        exit;

    } else {
        echo "<h2>E-mail ou senha incorretos!</h2>";
        echo "<a href='index.html'>Tentar novamente</a>";
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Erro ao realizar login. Tente novamente.";
}
