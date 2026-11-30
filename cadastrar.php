
<?php

require_once "conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Acesso inválido.");
}

// Recebe os dados do formulário
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

// Verifica se os campos foram preenchidos
if ($nome === "" || $email === "" || $senha === "") {
    exit("Preencha todos os campos.");
}

// Verifica o formato do e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Digite um e-mail válido.");
}

// Verifica o tamanho mínimo da senha
if (strlen($senha) < 8) {
    exit("A senha deve ter pelo menos 8 caracteres.");
}

// Protege a senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {

    // Insere o usuário no banco de dados
    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES (:nome, :email, :senha)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":senha" => $senhaHash
    ]);

    $mensagem = "Cadastro realizado com sucesso!";

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        $mensagem = "Este e-mail já está cadastrado.";
    } else {
        error_log($e->getMessage());
        $mensagem = "Não foi possível realizar o cadastro. Tente novamente.";
    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Cadastro</title>
    <style>
        body {
            background-color: #eee9df;
            font-family: Georgia, serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .mensagem {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 450px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        h2 {
            color: #263c50;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #263c50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        a:hover {
            background-color: #d4a373;
            color: #263c50;
        }
    </style>
</head>
<body>

    <div class="mensagem">
        <h2><?php echo htmlspecialchars($mensagem); ?></h2>
        <a href="criar-conta.html">Voltar</a>
    </div>

</body>
</html>
