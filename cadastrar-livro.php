<?php
ob_start();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Bloqueia quem não estiver logado ou não for o administrador
if (!isset($_SESSION["usuario_id"]) || strtolower(trim($_SESSION["usuario_email"] ?? "")) !== "teste@siteblib.com") {
    header("Location: livros.php");
    exit;
}

require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $autor = trim($_POST["autor"] ?? "");
    $genero = trim($_POST["genero"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $preco = str_replace(",", ".", $_POST["preco"] ?? "0");
    $imagem = trim($_POST["imagem"] ?? "");
    $arquivo = trim($_POST["arquivo"] ?? "");

    if ($titulo === "" || $autor === "" || $genero === "") {
        $mensagem = "Preencha título, autor e gênero.";
    } elseif (!is_numeric($preco) || (float)$preco < 0) {
        $mensagem = "Digite um preço válido.";
    } else {
        try {
            $sql = "INSERT INTO livros
                    (titulo, autor, genero, descricao, preco, imagem, arquivo)
                    VALUES
                    (:titulo, :autor, :genero, :descricao, :preco, :imagem, :arquivo)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                "titulo" => $titulo,
                "autor" => $autor,
                "genero" => $genero,
                "descricao" => $descricao,
                "preco" => (float)$preco,
                "imagem" => $imagem,
                "arquivo" => $arquivo
            ]);

            // Volta automaticamente para o catálogo já exibindo o novo livro
            header("Location: livros.php");
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $mensagem = "Erro ao cadastrar o livro.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Livro</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<main>
    <h1>Cadastrar Livro</h1>

    <?php if ($mensagem !== ""): ?>
        <p>
            <?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form action="cadastrar-livro.php" method="POST" autocomplete="off">
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" required>

        <label for="genero">Gênero:</label>
        <input type="text" id="genero" name="genero" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao"></textarea>

        <label for="preco">Preço (ex.: 50.00):</label>
        <input type="number" id="preco" name="preco"
               min="0" step="0.01" required>

        <label for="imagem">Caminho da imagem:</label>
        <input type="text" id="imagem" name="imagem" value="">

        <label for="arquivo">Arquivo HTML do livro:</label>
        <input type="text" id="arquivo" name="arquivo" value="">

        <button type="submit">Cadastrar Livro</button>
    </form>

    <p>
        <a href="livros.php">Voltar ao catálogo</a>
    </p>
</main>

</body>
</html>