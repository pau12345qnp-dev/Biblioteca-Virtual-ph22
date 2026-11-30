<?php
ob_start();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$isAjax = strtolower($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") === "xmlhttprequest";

if (!isset($_SESSION["usuario_id"]) || strtolower(trim($_SESSION["usuario_email"] ?? "")) !== "teste@siteblib.com") {
    if ($isAjax) {
        header("Content-Type: application/json; charset=UTF-8");
        http_response_code(403);
        echo json_encode(["sucesso" => false, "mensagem" => "Acesso negado."]);
        exit;
    }
    header("Location: livros.php");
    exit;
}

require_once "conexao.php";

$mensagem = "";
$tipoMensagem = "";
$livroEdicao = null;

// Função auxiliar para retornar a lista atualizada de livros
function buscarLivros(PDO $pdo, string $busca = ""): array {
    if ($busca !== "") {
        $stmt = $pdo->prepare(
            "SELECT id, titulo, autor, genero, descricao, preco, imagem, arquivo
             FROM livros
             WHERE titulo LIKE :busca OR autor LIKE :busca OR genero LIKE :busca
             ORDER BY id DESC"
        );
        $stmt->execute(["busca" => "%" . $busca . "%"]);
    } else {
        $stmt = $pdo->query(
            "SELECT id, titulo, autor, genero, descricao, preco, imagem, arquivo
             FROM livros
             ORDER BY id DESC"
        );
    }
    return $stmt->fetchAll();
}

// Endpoint AJAX para consulta em tempo real (GET ?ajax_busca=...)
if ($isAjax && $_SERVER["REQUEST_METHOD"] === "GET") {
    header("Content-Type: application/json; charset=UTF-8");

    if (isset($_GET["ajax_editar"])) {
        $idEditar = (int)$_GET["ajax_editar"];
        $stmt = $pdo->prepare("SELECT id, titulo, autor, genero, descricao, preco, imagem, arquivo FROM livros WHERE id = :id");
        $stmt->execute(["id" => $idEditar]);
        $livro = $stmt->fetch();

        echo json_encode([
            "sucesso" => (bool)$livro,
            "livro" => $livro ?: null,
            "mensagem" => $livro ? "" : "Livro não encontrado."
        ]);
        exit;
    }

    $termo = trim($_GET["busca"] ?? "");
    try {
        $lista = buscarLivros($pdo, $termo);
        echo json_encode(["sucesso" => true, "livros" => $lista]);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo json_encode(["sucesso" => false, "mensagem" => "Erro ao consultar livros."]);
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "editar") {
        $id = (int)($_POST["id"] ?? 0);
        $titulo = trim($_POST["titulo"] ?? "");
        $autor = trim($_POST["autor"] ?? "");
        $genero = trim($_POST["genero"] ?? "");
        $descricao = trim($_POST["descricao"] ?? "");
        $preco = str_replace(",", ".", $_POST["preco"] ?? "0");
        $imagem = trim($_POST["imagem"] ?? "");
        $arquivo = trim($_POST["arquivo"] ?? "");

        if ($id <= 0 || $titulo === "" || $autor === "" || $genero === "") {
            $mensagem = "Preencha corretamente título, autor e gênero.";
            $tipoMensagem = "erro";
        } elseif (!is_numeric($preco) || (float)$preco < 0) {
            $mensagem = "Digite um preço válido.";
            $tipoMensagem = "erro";
        } else {
            try {
                $sql = "UPDATE livros
                        SET titulo = :titulo,
                            autor = :autor,
                            genero = :genero,
                            descricao = :descricao,
                            preco = :preco,
                            imagem = :imagem,
                            arquivo = :arquivo
                        WHERE id = :id";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    "titulo" => $titulo,
                    "autor" => $autor,
                    "genero" => $genero,
                    "descricao" => $descricao,
                    "preco" => (float)$preco,
                    "imagem" => $imagem,
                    "arquivo" => $arquivo,
                    "id" => $id
                ]);

                $mensagem = "Livro atualizado com sucesso!";
                $tipoMensagem = "sucesso";
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $mensagem = "Erro ao atualizar o livro.";
                $tipoMensagem = "erro";
            }
        }

        if ($isAjax) {
            header("Content-Type: application/json; charset=UTF-8");
            $buscaAtual = trim($_POST["busca_atual"] ?? "");
            echo json_encode([
                "sucesso" => $tipoMensagem === "sucesso",
                "mensagem" => $mensagem,
                "livros" => $tipoMensagem === "sucesso" ? buscarLivros($pdo, $buscaAtual) : null
            ]);
            exit;
        }
    } elseif ($acao === "excluir") {
        $id = (int)($_POST["id"] ?? 0);

        if ($id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM livros WHERE id = :id");
                $stmt->execute(["id" => $id]);

                $mensagem = "Livro excluído com sucesso!";
                $tipoMensagem = "sucesso";
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $mensagem = "Erro ao excluir o livro.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "ID inválido para exclusão.";
            $tipoMensagem = "erro";
        }

        if ($isAjax) {
            header("Content-Type: application/json; charset=UTF-8");
            echo json_encode([
                "sucesso" => $tipoMensagem === "sucesso",
                "mensagem" => $mensagem,
                "id" => $id
            ]);
            exit;
        }
    }
}

if (isset($_GET["editar"])) {
    $idEditar = (int)$_GET["editar"];
    if ($idEditar > 0) {
        try {
            $stmt = $pdo->prepare("SELECT id, titulo, autor, genero, descricao, preco, imagem, arquivo FROM livros WHERE id = :id");
            $stmt->execute(["id" => $idEditar]);
            $livroEdicao = $stmt->fetch();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
    }
}

$busca = trim($_GET["busca"] ?? "");
try {
    $livros = buscarLivros($pdo, $busca);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $livros = [];
    $mensagem = "Erro ao consultar livros no banco de dados.";
    $tipoMensagem = "erro";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Livros - Biblioteca Virtual</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .painel-admin {
            background: #ceece7;
            color: #161515;
            max-width: 1150px;
            width: 94%;
            margin: 35px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.35);
        }

        .topo-admin {
            text-align: center;
            margin-bottom: 25px;
        }

        .topo-admin h1 {
            color: #173c40;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .menu-topo {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-verde { background: #239b50; color: white; }
        .btn-verde:hover { background: #176d37; }

        .btn-azul { background: #173c40; color: white; }
        .btn-azul:hover { background: #255b61; }

        .btn-amarelo { background: #d48806; color: white; }
        .btn-amarelo:hover { background: #ad6d00; }

        .btn-vermelho { background: #bd3838; color: white; }
        .btn-vermelho:hover { background: #8e2020; }

        .btn-cinza { background: #6c757d; color: white; }
        .btn-cinza:hover { background: #545b62; }

        .alerta {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }

        .alerta-sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alerta-erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .caixa-edicao {
            background: #f8ffff;
            border: 2px solid #8bbcb2;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 30px;
        }

        .caixa-edicao h2 {
            color: #173c40;
            margin-bottom: 16px;
            font-size: 22px;
        }

        .grid-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .campo-full {
            grid-column: 1 / -1;
        }

        .caixa-edicao label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #173c40;
            font-size: 14px;
        }

        .caixa-edicao input,
        .caixa-edicao textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .caixa-edicao textarea {
            min-height: 85px;
            resize: vertical;
        }

        .acoes-form {
            margin-top: 16px;
            display: flex;
            gap: 10px;
        }

        .barra-consulta {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .barra-consulta input {
            width: 320px;
            max-width: 100%;
            padding: 10px 12px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 15px;
        }

        .tabela-container {
            overflow-x: auto;
            background: #f8ffff;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #d5eee7;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #173c40;
            color: white;
        }

        tr:hover {
            background: #eefaf7;
        }

        .thumb-capa {
            width: 45px;
            height: 65px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .acoes-tabela {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        @media (max-width: 700px) {
            .grid-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<main>
    <section class="painel-admin">
        <div class="topo-admin">
            <h1>🛠️ Consultar e Editar Livros</h1>
            <div class="menu-topo">
                <a href="livros.php" class="btn btn-azul">← Voltar ao Catálogo</a>
                <a href="cadastrar-livro.php" class="btn btn-verde">➕ Cadastrar Novo Livro</a>
                <a href="logout.php" class="btn btn-vermelho">Sair</a>
            </div>
        </div>

        <div id="alerta-ajax"
             class="alerta <?= $tipoMensagem === "sucesso" ? "alerta-sucesso" : ($tipoMensagem === "erro" ? "alerta-erro" : "") ?>"
             style="<?= $mensagem === "" ? "display: none;" : "" ?>">
            <?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?>
        </div>

        <div id="caixa-edicao" class="caixa-edicao" style="<?= $livroEdicao ? "" : "display: none;" ?>">
            <h2 id="titulo-caixa-edicao">
                ✏️ Editando: <?= $livroEdicao ? htmlspecialchars($livroEdicao["titulo"], ENT_QUOTES, "UTF-8") : "" ?>
            </h2>
            <form id="form-editar-livro" action="gerenciar-livros.php" method="POST" autocomplete="off">
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" id="edit-id" name="id" value="<?= $livroEdicao ? (int)$livroEdicao["id"] : "" ?>">

                <div class="grid-form">
                    <div>
                        <label for="titulo">Título:</label>
                        <input type="text" id="titulo" name="titulo" required
                               value="<?= $livroEdicao ? htmlspecialchars($livroEdicao["titulo"], ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div>
                        <label for="autor">Autor:</label>
                        <input type="text" id="autor" name="autor" required
                               value="<?= $livroEdicao ? htmlspecialchars($livroEdicao["autor"], ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div>
                        <label for="genero">Gênero:</label>
                        <input type="text" id="genero" name="genero" required
                               value="<?= $livroEdicao ? htmlspecialchars($livroEdicao["genero"], ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div>
                        <label for="preco">Preço (ex.: 50.00):</label>
                        <input type="number" id="preco" name="preco" min="0" step="0.01" required
                               value="<?= $livroEdicao ? htmlspecialchars(number_format((float)$livroEdicao["preco"], 2, ".", ""), ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div>
                        <label for="imagem">Caminho da imagem:</label>
                        <input type="text" id="imagem" name="imagem"
                               value="<?= $livroEdicao ? htmlspecialchars($livroEdicao["imagem"] ?? "", ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div>
                        <label for="arquivo">Arquivo HTML do livro:</label>
                        <input type="text" id="arquivo" name="arquivo"
                               value="<?= $livroEdicao ? htmlspecialchars($livroEdicao["arquivo"] ?? "", ENT_QUOTES, "UTF-8") : "" ?>">
                    </div>

                    <div class="campo-full">
                        <label for="descricao">Descrição:</label>
                        <textarea id="descricao" name="descricao"><?= $livroEdicao ? htmlspecialchars($livroEdicao["descricao"] ?? "", ENT_QUOTES, "UTF-8") : "" ?></textarea>
                    </div>
                </div>

                <div class="acoes-form">
                    <button type="submit" id="btn-salvar-edicao" class="btn btn-verde">💾 Salvar Alterações</button>
                    <button type="button" id="btn-cancelar-edicao" class="btn btn-cinza">Cancelar</button>
                </div>
            </form>
        </div>

        <form id="form-consulta" action="gerenciar-livros.php" method="GET" class="barra-consulta">
            <input type="search" id="campo-busca" name="busca" placeholder="🔎 Consultar por título, autor ou gênero..."
                   value="<?= htmlspecialchars($busca, ENT_QUOTES, "UTF-8") ?>">
            <button type="submit" class="btn btn-azul">Pesquisar</button>
            <button type="button" id="btn-limpar-busca" class="btn btn-cinza"
                    style="<?= $busca === "" ? "display: none;" : "" ?>">Limpar filtro</button>
        </form>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Gênero</th>
                        <th>Preço</th>
                        <th>Arquivo HTML</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabela-livros-body">
                    <?php if (empty($livros)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 20px;">
                                Nenhum livro encontrado.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($livros as $livro): ?>
                            <tr id="linha-livro-<?= (int)$livro["id"] ?>">
                                <td><?= (int)$livro["id"] ?></td>
                                <td>
                                    <?php if (!empty(trim($livro["imagem"] ?? ""))): ?>
                                        <img src="<?= htmlspecialchars($livro["imagem"], ENT_QUOTES, "UTF-8") ?>"
                                             alt="Capa" class="thumb-capa">
                                    <?php else: ?>
                                        <span>Sem capa</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($livro["titulo"], ENT_QUOTES, "UTF-8") ?></strong></td>
                                <td><?= htmlspecialchars($livro["autor"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($livro["genero"], ENT_QUOTES, "UTF-8") ?></td>
                                <td>R$ <?= number_format((float)$livro["preco"], 2, ",", ".") ?></td>
                                <td><?= htmlspecialchars($livro["arquivo"] ?: "—", ENT_QUOTES, "UTF-8") ?></td>
                                <td>
                                    <div class="acoes-tabela">
                                        <a href="gerenciar-livros.php?editar=<?= (int)$livro["id"] ?>"
                                           class="btn btn-amarelo btn-editar-ajax"
                                           data-id="<?= (int)$livro["id"] ?>">
                                            ✏️ Editar
                                        </a>
                                        <form action="gerenciar-livros.php" method="POST" style="display:inline;"
                                              class="form-excluir-ajax" data-id="<?= (int)$livro["id"] ?>">
                                            <input type="hidden" name="acao" value="excluir">
                                            <input type="hidden" name="id" value="<?= (int)$livro["id"] ?>">
                                            <button type="submit" class="btn btn-vermelho">🗑️ Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
const alertaEl = document.getElementById("alerta-ajax");
const caixaEdicao = document.getElementById("caixa-edicao");
const formEditar = document.getElementById("form-editar-livro");
const campoBusca = document.getElementById("campo-busca");
const btnLimparBusca = document.getElementById("btn-limpar-busca");
const tbody = document.getElementById("tabela-livros-body");

function mostrarAlerta(mensagem, tipo = "sucesso") {
    alertaEl.textContent = mensagem;
    alertaEl.className = "alerta " + (tipo === "sucesso" ? "alerta-sucesso" : "alerta-erro");
    alertaEl.style.display = "block";
}

function escaparHtml(texto) {
    const div = document.createElement("div");
    div.textContent = texto ?? "";
    return div.innerHTML;
}

function formatarPreco(valor) {
    return "R$ " + Number(valor || 0).toFixed(2).replace(".", ",");
}

function renderizarTabela(livros) {
    if (!livros || livros.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">
                    Nenhum livro encontrado.
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = livros.map(livro => {
        const capaHtml = (livro.imagem && livro.imagem.trim() !== "")
            ? `<img src="${escaparHtml(livro.imagem)}" alt="Capa" class="thumb-capa">`
            : `<span>Sem capa</span>`;
        const arquivoHtml = (livro.arquivo && livro.arquivo.trim() !== "")
            ? escaparHtml(livro.arquivo)
            : "—";

        return `
            <tr id="linha-livro-${Number(livro.id)}">
                <td>${Number(livro.id)}</td>
                <td>${capaHtml}</td>
                <td><strong>${escaparHtml(livro.titulo)}</strong></td>
                <td>${escaparHtml(livro.autor)}</td>
                <td>${escaparHtml(livro.genero)}</td>
                <td>${formatarPreco(livro.preco)}</td>
                <td>${arquivoHtml}</td>
                <td>
                    <div class="acoes-tabela">
                        <a href="gerenciar-livros.php?editar=${Number(livro.id)}"
                           class="btn btn-amarelo btn-editar-ajax"
                           data-id="${Number(livro.id)}">
                            ✏️ Editar
                        </a>
                        <form action="gerenciar-livros.php" method="POST" style="display:inline;"
                              class="form-excluir-ajax" data-id="${Number(livro.id)}">
                            <input type="hidden" name="acao" value="excluir">
                            <input type="hidden" name="id" value="${Number(livro.id)}">
                            <button type="submit" class="btn btn-vermelho">🗑️ Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>`;
    }).join("");
}

// 1. CONSULTAR LIVROS EM TEMPO REAL (AJAX GET)
let timerBusca = null;
async function consultarLivrosAjax(termo) {
    btnLimparBusca.style.display = termo.trim() !== "" ? "inline-block" : "none";

    try {
        const resposta = await fetch(`gerenciar-livros.php?busca=${encodeURIComponent(termo)}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        });
        const dados = await resposta.json();
        if (dados.sucesso) {
            renderizarTabela(dados.livros);
        }
    } catch (erro) {
        mostrarAlerta("Erro ao consultar livros.", "erro");
    }
}

campoBusca.addEventListener("input", () => {
    clearTimeout(timerBusca);
    timerBusca = setTimeout(() => {
        consultarLivrosAjax(campoBusca.value);
    }, 250);
});

document.getElementById("form-consulta").addEventListener("submit", (e) => {
    e.preventDefault();
    consultarLivrosAjax(campoBusca.value);
});

btnLimparBusca.addEventListener("click", () => {
    campoBusca.value = "";
    consultarLivrosAjax("");
});

// 2. ABRIR FORMULÁRIO DE EDIÇÃO VIA AJAX (GET)
tbody.addEventListener("click", async (e) => {
    const btnEditar = e.target.closest(".btn-editar-ajax");
    if (!btnEditar) return;

    e.preventDefault();
    const id = btnEditar.dataset.id;

    try {
        const resposta = await fetch(`gerenciar-livros.php?ajax_editar=${encodeURIComponent(id)}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        });
        const dados = await resposta.json();

        if (dados.sucesso && dados.livro) {
            const l = dados.livro;
            document.getElementById("titulo-caixa-edicao").textContent = "✏️ Editando: " + l.titulo;
            document.getElementById("edit-id").value = l.id;
            document.getElementById("titulo").value = l.titulo;
            document.getElementById("autor").value = l.autor;
            document.getElementById("genero").value = l.genero;
            document.getElementById("preco").value = Number(l.preco).toFixed(2);
            document.getElementById("imagem").value = l.imagem || "";
            document.getElementById("arquivo").value = l.arquivo || "";
            document.getElementById("descricao").value = l.descricao || "";

            caixaEdicao.style.display = "block";
            caixaEdicao.scrollIntoView({ behavior: "smooth" });
        } else {
            mostrarAlerta(dados.mensagem || "Não foi possível carregar o livro.", "erro");
        }
    } catch (erro) {
        mostrarAlerta("Erro ao carregar dados para edição.", "erro");
    }
});

document.getElementById("btn-cancelar-edicao").addEventListener("click", () => {
    caixaEdicao.style.display = "none";
    formEditar.reset();
});

// SALVAR EDIÇÃO VIA AJAX (POST)
formEditar.addEventListener("submit", async (e) => {
    e.preventDefault();
    const btnSalvar = document.getElementById("btn-salvar-edicao");
    const formData = new FormData(formEditar);
    formData.append("busca_atual", campoBusca.value);

    btnSalvar.disabled = true;
    btnSalvar.textContent = "Salvando...";

    try {
        const resposta = await fetch("gerenciar-livros.php", {
            method: "POST",
            headers: { "X-Requested-With": "XMLHttpRequest" },
            body: formData
        });
        const dados = await resposta.json();

        mostrarAlerta(dados.mensagem, dados.sucesso ? "sucesso" : "erro");

        if (dados.sucesso) {
            caixaEdicao.style.display = "none";
            if (dados.livros) {
                renderizarTabela(dados.livros);
            }
        }
    } catch (erro) {
        mostrarAlerta("Erro de comunicação ao salvar alterações.", "erro");
    } finally {
        btnSalvar.disabled = false;
        btnSalvar.textContent = "💾 Salvar Alterações";
    }
});

// 3. EXCLUIR LIVRO VIA AJAX (POST)
tbody.addEventListener("submit", async (e) => {
    const formExcluir = e.target.closest(".form-excluir-ajax");
    if (!formExcluir) return;

    e.preventDefault();
    if (!confirm("Tem certeza que deseja excluir este livro?")) return;

    const id = formExcluir.dataset.id;
    const formData = new FormData(formExcluir);

    try {
        const resposta = await fetch("gerenciar-livros.php", {
            method: "POST",
            headers: { "X-Requested-With": "XMLHttpRequest" },
            body: formData
        });
        const dados = await resposta.json();

        mostrarAlerta(dados.mensagem, dados.sucesso ? "sucesso" : "erro");

        if (dados.sucesso) {
            const linha = document.getElementById("linha-livro-" + id);
            if (linha) linha.remove();

            if (document.getElementById("edit-id").value === String(id)) {
                caixaEdicao.style.display = "none";
            }

            if (tbody.querySelectorAll("tr").length === 0) {
                renderizarTabela([]);
            }
        }
    } catch (erro) {
        mostrarAlerta("Erro de comunicação ao excluir o livro.", "erro");
    }
});
</script>

</body>
</html>