<?php
    require_once("funcoes.php");
    require_once("consultas_filmes.php");

    $id = $_GET["id"] ?? 0;
    $erro = "";
    $filme = null;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (trim($_POST["titulo"]) == "") {
            $erro = "Informe o título.";
        } elseif ($_POST["imagem_url"] != "" && !filter_var($_POST["imagem_url"], FILTER_VALIDATE_URL)) {
            $erro = "O link do pôster é inválido.";
        }

        if ($erro == "") {
            if ($id) {
                editarFilme($conexao, $id, $_POST);
            } else {
                inserirFilme($conexao, $_POST);
            }
            header("Location: filmes.php");
            exit;
        }
        $filme = $_POST;
    }

    if (!$filme) {
        if ($id) {
            $filme = buscarFilme($conexao, $id);
        } else {
            $filme = ["titulo" => "", "ano" => "", "duracao_min" => "", "diretor" => "", "pais" => "",
                    "genero" => "", "classificacao" => "", "sinopse" => "", "imagem_url" => ""];
        }
    }

    $pagina = "filmes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="filmes.php" class="voltar">&larr; Voltar para filmes</a>
        <div class="topo_pagina">
            <div>
                <h1 class="titulo"><?= $id ? "Editar filme" : "Cadastrar filme" ?></h1>
                <p class="subtitulo">Campos marcados com <span style="color: var(--cor_vermelho);">*</span> são obrigatórios.</p>
            </div>
        </div>

        <?php if ($erro != "") { ?>
            <div class="alerta alerta_erro" style="margin-bottom: 18px;"><?= e($erro) ?></div>
        <?php } ?>

        <form class="pure-form" method="post">
            <div class="grade_formulario">
                <section class="container">
                    <div class="campo">
                        <label for="titulo">Título <span class="obrigatorio">*</span></label>
                        <input type="text" id="titulo" name="titulo" required value="<?= e($filme["titulo"]) ?>">
                    </div>
                    <div class="linha_campos">
                        <div class="campo">
                            <label for="ano">Ano de lançamento <span class="obrigatorio">*</span></label>
                            <input type="number" id="ano" name="ano" min="1888" required value="<?= $filme["ano"] ?>">
                        </div>
                        <div class="campo">
                            <label for="duracao_min">Duração (min) <span class="obrigatorio">*</span></label>
                            <input type="number" id="duracao_min" name="duracao_min" min="1" required value="<?= $filme["duracao_min"] ?>">
                        </div>
                    </div>
                    <div class="linha_campos">
                        <div class="campo">
                            <label for="diretor">Diretor <span class="obrigatorio">*</span></label>
                            <input type="text" id="diretor" name="diretor" required value="<?= e($filme["diretor"]) ?>">
                        </div>
                        <div class="campo">
                            <label for="pais">País de origem <span class="obrigatorio">*</span></label>
                            <input type="text" id="pais" name="pais" required value="<?= e($filme["pais"]) ?>">
                        </div>
                    </div>
                    <div class="linha_campos">
                        <div class="campo">
                            <label for="genero">Gênero <span class="obrigatorio">*</span></label>
                            <select id="genero" name="genero" required>
                                <option value="">Selecione</option>
                                <?php foreach (["Terror", "Suspense", "Ficção científica", "Drama", "Comédia"] as $genero) { ?>
                                    <option <?= $genero == $filme["genero"] ? "selected" : "" ?>><?= $genero ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="campo">
                            <label for="classificacao">Classificação indicativa <span class="obrigatorio">*</span></label>
                            <select id="classificacao" name="classificacao" required>
                                <option value="">Selecione</option>
                                <?php foreach (["L", "10", "12", "14", "16", "18"] as $classificacao) { ?>
                                    <option <?= $classificacao == $filme["classificacao"] ? "selected" : "" ?>><?= $classificacao ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="sinopse">Sinopse</label>
                        <textarea id="sinopse" name="sinopse"><?= e($filme["sinopse"]) ?></textarea>
                    </div>
                    <div class="acoes_formulario">
                        <button type="submit" class="botao botao_primario">Salvar filme</button>
                        <a href="filmes.php" class="botao botao_secundario">Cancelar</a>
                    </div>
                </section>
                <section class="container">
                    <h2 class="titulo_secundario" style="margin-bottom: 12px;">Pôster</h2>
                    <div class="campo">
                        <label for="imagem_url">URL da imagem</label>
                        <input type="url" id="imagem_url" name="imagem_url" placeholder="https://..." value="<?= e($filme["imagem_url"]) ?>">
                    </div>
                </section>
            </div>
        </form>
    </main>
<?php include("rodape.php"); ?>
