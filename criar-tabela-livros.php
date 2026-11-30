
<?php
require_once "conexao.php";

$sql = "CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    genero VARCHAR(80) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    imagem VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $pdo->exec($sql);
    echo "Tabela livros criada com sucesso!";
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Erro ao criar a tabela.";
}
?>
