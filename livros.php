<?php
ob_start();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.html");
    exit;
}

$ehAdmin = (strtolower(trim($_SESSION["usuario_email"] ?? "")) === "teste@siteblib.com");

require_once "conexao.php";
try {
    $stmt = $pdo->query(
        "SELECT id, titulo, autor, genero, descricao, preco, imagem, arquivo
         FROM livros
         ORDER BY id DESC"
    );

    $livrosBanco = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    $livrosBanco = [];
    $erroLivros = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Virtual - Catálogo</title>

    <link rel="stylesheet" href="estilo.css">

    <style>
        .catalogo {
            background: #ceece7;
            color: #161515;
            max-width: 1200px;
            width: 94%;
            margin: 35px auto;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.35);
        }

        .cabecalho-catalogo {
            text-align: center;
            margin-bottom: 30px;
        }

        .cabecalho-catalogo h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #173c40;
        }

        .cabecalho-catalogo h1 {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .cabecalho-catalogo p {
            color: #444;
            font-size: 16px;
        }

        .filtros {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 30px 0;
        }

        .pesquisa-livros,
        .filtro-genero {
            padding: 12px;
            border: 1px solid #aaa;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        .pesquisa-livros {
            width: 300px;
            max-width: 100%;
        }

        .filtro-genero {
            cursor: pointer;
        }

        .pesquisa-livros:focus,
        .filtro-genero:focus {
            outline: 2px solid #287c70;
        }

        .titulo-secao {
            color: #173c40;
            font-size: 23px;
            margin: 30px 0 20px;
            border-bottom: 2px solid #8bbcb2;
            padding-bottom: 10px;
        }

        .lista-livros {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            list-style: none;
            padding: 10px 0;
        }

        .livro {
            background: #f8ffff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .livro:hover {
            transform: translateY(-7px);
            box-shadow: 0 9px 20px rgba(0,0,0,0.25);
        }

        .livro > a {
            display: inline-block;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            width: auto !important;
            height: auto !important;
            box-shadow: none !important;
        }

        .capa-livro {
            width: 175px;
            height: 260px;
            object-fit: cover;
            border-radius: 7px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.35);
            transition: transform 0.3s;
        }

        .capa-livro:hover {
            transform: scale(1.06);
        }

        .informacoes-livro {
            width: 100%;
            margin-top: 20px;
        }

        .informacoes-livro h3 {
            font-size: 21px;
            color: #173c40;
            margin-bottom: 8px;
            text-align: center;
        }

        .informacoes-livro h3 .link-livro,
        .informacoes-livro h3 .link-livro:hover {
            display: inline;
            background: transparent !important;
            color: #173c40 !important;
            padding: 0 !important;
            margin: 0 !important;
            width: auto !important;
            height: auto !important;
            border: none !important;
            box-shadow: none !important;
            text-decoration: none;
            font-size: inherit;
            font-weight: inherit;
        }

        .informacoes-livro h3 .link-livro:hover {
            text-decoration: underline;
        }

        .autor {
            color: #555;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .genero {
            display: inline-block;
            background: #d5eee7;
            color: #17534b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .descricao {
            font-size: 14px;
            line-height: 1.6;
            color: #444;
            min-height: 90px;
            text-align: justify;
        }

        .preco {
            font-size: 21px;
            font-weight: bold;
            color: #08723b;
            margin: 15px 0;
        }

        .area-compra {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: auto;
            padding-top: 10px;
        }

        .qtd-input {
            width: 55px;
            padding: 9px 5px;
            border: 1px solid #bbb;
            border-radius: 5px;
            text-align: center;
        }

        .btn-comprar {
            background: #239b50;
            color: white;
            border: none;
            padding: 11px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        .btn-comprar:hover {
            background: #176d37;
            transform: scale(1.05);
        }

        .btn-ler {
            background: #173c40 !important;
        }

        .btn-ler:hover {
            background: #255b61 !important;
        }

        .acoes-usuario a,
        .area-compra a.btn-ler {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: auto !important;
            height: auto !important;
            min-height: unset !important;
            margin: 0 !important;
            line-height: 1.2;
        }

        .carrinho {
            background: #e4f5ef;
            border: 2px solid #8bbcb2;
            border-radius: 10px;
            padding: 22px;
            margin-top: 35px;
        }

        .carrinho h2 {
            color: #173c40;
            margin-bottom: 12px;
        }

        .carrinho p {
            margin: 8px 0;
        }

        .btn-limpar {
            background: #bd3838;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-limpar:hover {
            background: #8e2020;
        }

        .mensagem-vazia {
            display: none;
            text-align: center;
            padding: 25px;
            color: #555;
            font-size: 17px;
        }

        .voltar-inicio {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #aaa;
            padding-top: 25px;
        }

        .voltar-inicio a {
            display: inline-block;
            padding: 12px 20px;
            background: #ffffff;
            color: #173c40;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .voltar-inicio a:hover {
            background: #173c40;
            color: white;
        }

        .rodape-catalogo {
            text-align: center;
            margin-top: 25px;
            padding: 15px;
            color: #444;
            border-top: 1px solid #aaa;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .lista-livros {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .catalogo {
                padding: 20px 14px;
                width: 96%;
            }

            .lista-livros {
                grid-template-columns: 1fr;
            }

            .cabecalho-catalogo h2 {
                font-size: 25px;
            }

            .pesquisa-livros {
                width: 100%;
            }

            .filtros {
                flex-direction: column;
                align-items: stretch;
            }

            .filtro-genero {
                width: 100%;
            }
        }

        .acoes-usuario {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin: 12px 0 20px;
            flex-wrap: wrap;
        }

        .btn-cadastrar-livro {
            display: inline-block;
            background: #239b50 !important;
            color: white !important;
            padding: 9px 16px !important;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-cadastrar-livro:hover {
            background: #176d37 !important;
            transform: scale(1.03);
        }

        .btn-gerenciar-livros {
            display: inline-block;
            background: #173c40 !important;
            color: white !important;
            padding: 9px 16px !important;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-gerenciar-livros:hover {
            background: #255b61 !important;
            transform: scale(1.03);
        }

        .btn-sair {
            display: inline-block;
            background: #bd3838 !important;
            color: white !important;
            padding: 9px 16px !important;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-sair:hover {
            background: #8e2020 !important;
        }
    </style>
</head>

<body>

<main>

    <section class="catalogo">

        <div class="cabecalho-catalogo">
            <p>
                Bem-vindo,
                <?= htmlspecialchars($_SESSION["usuario_nome"] ?? "Leitor", ENT_QUOTES, "UTF-8") ?>!
            </p>

            <div class="acoes-usuario">
                <?php if ($ehAdmin): ?>
                    <a href="cadastrar-livro.php" class="btn-cadastrar-livro">➕ Cadastrar Livro</a>
                    <a href="gerenciar-livros.php" class="btn-gerenciar-livros">🛠️ Gerenciar Livros</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-sair">Sair da conta</a>
            </div>

            <h2>📚 BIBLIOTECA VIRTUAL</h2>

            <h1>Explorando o Conhecimento</h1>

            <p>
                Descubra novas histórias, conheça grandes autores
                e encontre sua próxima leitura!
            </p>
        </div>

        <div class="filtros">
            <input
                type="search"
                id="pesquisa"
                class="pesquisa-livros"
                placeholder="🔎 Pesquisar livro ou autor..."
                aria-label="Pesquisar livros">

            <select id="filtroGenero" class="filtro-genero">
                <option value="todos">Todos os gêneros</option>

                <?php
                $generos = [];

                foreach ($livrosBanco as $livro) {
                    $genero = trim($livro["genero"] ?? "");

                    if ($genero !== "") {
                        $generos[strtolower($genero)] = $genero;
                    }
                }

                foreach ($generos as $valor => $nome):
                ?>
                    <option value="<?= htmlspecialchars($valor, ENT_QUOTES, "UTF-8") ?>">
                        <?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <h2 class="titulo-secao">Nosso Acervo Literário</h2>

        <ul class="lista-livros" id="listaLivros">

            <?php if (!empty($erroLivros)): ?>
                <li class="livro">
                    Não foi possível carregar os livros do banco de dados.
                </li>
            <?php elseif (empty($livrosBanco)): ?>
                <li class="livro">
                    Nenhum livro cadastrado no banco de dados.
                </li>
            <?php else: ?>

                <?php foreach ($livrosBanco as $livro): ?>

                    <?php
                    $titulo = $livro["titulo"] ?? "";
                    $autor = $livro["autor"] ?? "";
                    $genero = $livro["genero"] ?? "";
                    $descricao = $livro["descricao"] ?? "";
                    $preco = (float)($livro["preco"] ?? 0);
                    $imagem = trim($livro["imagem"] ?? "");
                    $arquivo = trim($livro["arquivo"] ?? "");
                    ?>

                    <li class="livro"
                        data-titulo="<?= htmlspecialchars(strtolower($titulo), ENT_QUOTES, "UTF-8") ?>"
                        data-autor="<?= htmlspecialchars(strtolower($autor), ENT_QUOTES, "UTF-8") ?>"
                        data-genero="<?= htmlspecialchars(strtolower(trim($genero)), ENT_QUOTES, "UTF-8") ?>">

                        <?php if ($imagem !== ""): ?>
                            <?php if ($arquivo !== ""): ?>
                                <a href="<?= htmlspecialchars($arquivo, ENT_QUOTES, "UTF-8") ?>" title="Ler <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>">
                                    <img
                                        src="<?= htmlspecialchars($imagem, ENT_QUOTES, "UTF-8") ?>"
                                        alt="Capa de <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>"
                                        class="capa-livro">
                                </a>
                            <?php else: ?>
                                <img
                                    src="<?= htmlspecialchars($imagem, ENT_QUOTES, "UTF-8") ?>"
                                    alt="Capa de <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>"
                                    class="capa-livro">
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="informacoes-livro">
                            <h3>
                                <?php if ($arquivo !== ""): ?>
                                    <a href="<?= htmlspecialchars($arquivo, ENT_QUOTES, "UTF-8") ?>" class="link-livro">
                                        <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>
                                    </a>
                                <?php else: ?>
                                    <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>
                                <?php endif; ?>
                            </h3>

                            <p class="autor">
                                <?= htmlspecialchars($autor, ENT_QUOTES, "UTF-8") ?>
                            </p>

                            <span class="genero">
                                <?= htmlspecialchars($genero, ENT_QUOTES, "UTF-8") ?>
                            </span>

                            <p class="descricao">
                                <?= htmlspecialchars($descricao, ENT_QUOTES, "UTF-8") ?>
                            </p>
                        </div>

                        <p class="preco">
                            R$ <?= number_format($preco, 2, ",", ".") ?>
                        </p>

                        <div class="area-compra">
                            <?php if ($arquivo !== ""): ?>
                                <a href="<?= htmlspecialchars($arquivo, ENT_QUOTES, "UTF-8") ?>"
                                   class="btn-comprar btn-ler">
                                    📖 Ler
                                </a>
                            <?php endif; ?>

                            <input
                                type="number"
                                class="qtd-input"
                                value="1"
                                min="1"
                                max="99"
                                aria-label="Quantidade de <?= htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") ?>">

                            <button
                                class="btn-comprar"
                                onclick="comprarLivro(<?= htmlspecialchars(json_encode($titulo, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), ENT_QUOTES, "UTF-8") ?>, <?= number_format($preco, 2, ".", "") ?>, this)">
                                🛒 Adicionar
                            </button>
                        </div>

                    </li>

                <?php endforeach; ?>

            <?php endif; ?>

        </ul>

        <p class="mensagem-vazia" id="mensagemVazia">
            Nenhum livro encontrado. Tente outra pesquisa!
        </p>

        <section class="carrinho">
            <h2>🛒 Meu Carrinho</h2>

            <p>
                Livros adicionados:
                <strong id="quantidadeCarrinho">0</strong>
            </p>

            <p>
                Valor total:
                <strong id="totalCarrinho">R$ 0,00</strong>
            </p>

            <button class="btn-limpar" onclick="limparCarrinho()">
                Limpar Carrinho
            </button>
        </section>

        <div class="voltar-inicio">
            <a href="index.html">
                ← Voltar para a Página Inicial
            </a>
        </div>

        <footer class="rodape-catalogo">
            <p>
                © 2026 Biblioteca Virtual -
                Conhecimento que transforma!
            </p>
        </footer>

    </section>

</main>

<script src="script.js" defer></script>

<script>
    let quantidadeTotal = 0;
    let valorTotal = 0;

    function comprarLivro(titulo, preco, botao) {
        const campoQuantidade = botao.parentElement.querySelector('.qtd-input');
        const quantidade = Number(campoQuantidade.value);

        if (!Number.isInteger(quantidade) || quantidade < 1 || quantidade > 99) {
            alert("Digite uma quantidade válida entre 1 e 99.");
            campoQuantidade.focus();
            return;
        }

        const subtotal = preco * quantidade;

        quantidadeTotal += quantidade;
        valorTotal += subtotal;

        document.getElementById('quantidadeCarrinho').textContent = quantidadeTotal;
        document.getElementById('totalCarrinho').textContent = valorTotal.toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });

        alert(
            "Livro adicionado ao carrinho!\n\n" +
            "Livro: " + titulo + "\n" +
            "Quantidade: " + quantidade + "\n" +
            "Subtotal: " + subtotal.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            })
        );
    }

    function limparCarrinho() {
        if (quantidadeTotal === 0) {
            alert("Seu carrinho já está vazio.");
            return;
        }

        const confirmar = confirm("Deseja realmente limpar seu carrinho?");

        if (confirmar) {
            quantidadeTotal = 0;
            valorTotal = 0;

            document.getElementById('quantidadeCarrinho').textContent = 0;
            document.getElementById('totalCarrinho').textContent = 'R$ 0,00';

            alert("Carrinho limpo com sucesso!");
        }
    }

    const pesquisa = document.getElementById('pesquisa');
    const filtro = document.getElementById('filtroGenero');
    const livros = document.querySelectorAll('.livro');
    const mensagemVazia = document.getElementById('mensagemVazia');

    function filtrarLivros() {
        const termo = pesquisa.value.toLowerCase().trim();
        const generoSelecionado = filtro.value;
        let encontrados = 0;

        livros.forEach(function(livro) {
            const titulo = livro.dataset.titulo;
            const autor = livro.dataset.autor;
            const genero = livro.dataset.genero;

            const correspondePesquisa = titulo.includes(termo) || autor.includes(termo);
            const correspondeGenero = generoSelecionado === 'todos' || genero === generoSelecionado;

            if (correspondePesquisa && correspondeGenero) {
                livro.style.display = 'flex';
                encontrados++;
            } else {
                livro.style.display = 'none';
            }
        });

        mensagemVazia.style.display = encontrados === 0 ? 'block' : 'none';
    }

    pesquisa.addEventListener('input', filtrarLivros);
    filtro.addEventListener('change', filtrarLivros);
</script>

</body>
</html>