<?php
    require_once("funcoes.php");
    require_once("consultas_filmes.php");
    require_once("consultas_exemplares.php");
    require_once("consultas_estantes.php");

    $id = $_GET["id"];
    $erro = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST["acao"] == "remover_filme") {
            if (filmeTemExemplarAlugado($conexao, $id)) {
                $erro = "Não é possível remover o filme: há exemplar alugado.";
            } else {
                deletarFilme($conexao, $id);
                header("Location: filmes.php");
                exit;
            }
        }
        if ($_POST["acao"] == "remover_exemplar") {
            $exemplar = buscarExemplar($conexao, $_POST["id_exemplar"]);
            if ($exemplar && $exemplar["status"] == "Alugado") {
                $erro = "Não é possível remover um exemplar alugado.";
            } else {
                deletarExemplar($conexao, $_POST["id_exemplar"]);
            }
        }
        if ($_POST["acao"] == "salvar_exemplar") {
            if ($_POST["id_exemplar"]) {
                editarExemplar($conexao, $_POST["id_exemplar"], $_POST);
            } else {
                inserirExemplar($conexao, $id, $_POST);
            }
        }
        if ($erro == "") {
            header("Location: filme_detalhes.php?id=$id");
            exit;
        }
    }

    $janela_aberta = isset($_GET["exemplar"]);
    $exemplar = ["id_exemplar" => 0, "midia" => "", "estante_codigo" => "", "status" => "Disponível", "diaria" => "", "preco_venda" => ""];
    if ($janela_aberta && $_GET["exemplar"] != "novo") {
        $exemplar = buscarExemplar($conexao, $_GET["exemplar"]);
    }

    $filme = buscarFilme($conexao, $id);
    $exemplares = listarExemplaresDoFilme($conexao, $id);
    $estantes = listarEstantes($conexao);

    $pagina = "filmes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="filmes.php" class="voltar">&larr; Voltar para filmes</a>
        <div class="topo_pagina">
            <h1 class="titulo"><?= e($filme["titulo"]) ?></h1>
            <div class="grupo_botoes">
                <a href="filme_form.php?id=<?= $id ?>" class="botao botao_secundario">Editar filme</a>
                <button type="button" class="botao botao_perigo" onclick="abrirJanela('janela_remover')">Remover filme</button>
            </div>
        </div>
                
        <?php if ($erro != "") { ?>
            <div class="alerta alerta_erro" style="margin-bottom: 18px;"><?= e($erro) ?></div>
        <?php } ?>

        <section class="container detalhes_filme">
            <div class="poster">
                <?php if ($filme["imagem_url"]) { ?>
                    <img src="<?= e($filme["imagem_url"]) ?>" alt="Pôster de <?= e($filme["titulo"]) ?>">
                <?php } else { ?>
                    Sem imagem
                <?php } ?>
            </div>
            <div class="detalhes_dados">
                <div class="dado"><span>Ano de lançamento</span><strong><?= $filme["ano"] ?></strong></div>
                <div class="dado"><span>Diretor</span><strong><?= e($filme["diretor"]) ?></strong></div>
                <div class="dado"><span>País de origem</span><strong><?= e($filme["pais"]) ?></strong></div>
                <div class="dado"><span>Gênero</span><strong><?= e($filme["genero"]) ?></strong></div>
                <div class="dado"><span>Duração</span><strong><?= $filme["duracao_min"] ?> min</strong></div>
                <div class="dado"><span>Classificação indicativa</span><strong><span class="etiqueta etiqueta_vermelha"><?= e($filme["classificacao"]) ?></span></strong></div>
                <div class="dado dado_largo">
                    <span>Sinopse</span>
                    <p><?= e($filme["sinopse"]) ?></p>
                </div>
            </div>
        </section>

        <section class="container">
            <div class="cabecalho_container">
                <h2 class="titulo_secundario">Exemplares</h2>
                <a href="filme_detalhes.php?id=<?= $id ?>&exemplar=novo" class="botao botao_primario">Adicionar exemplar</a>
            </div>
            <div class="tabela_rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Mídia</th>
                            <th>Estante / setor</th>
                            <th>Situação</th>
                            <th>Diária</th>
                            <th>Preço de venda</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exemplares as $item) { ?>
                            <tr>
                                <td><?= $item["id_exemplar"] ?></td>
                                <td><?= $item["midia"] ?></td>
                                <td><?= e($item["estante_codigo"]) ?> · <?= e($item["setor"]) ?></td>
                                <td><span class="etiqueta <?= corEtiqueta($item["status"]) ?>"><?= $item["status"] ?></span></td>
                                <td><?= formatarDinheiro($item["diaria"]) ?></td>
                                <td><?= formatarDinheiro($item["preco_venda"]) ?></td>
                                <td class="acoes">
                                    <a href="filme_detalhes.php?id=<?= $id ?>&exemplar=<?= $item["id_exemplar"] ?>" class="botao botao_secundario botao_pequeno">Editar</a>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="acao" value="remover_exemplar">
                                        <input type="hidden" name="id_exemplar" value="<?= $item["id_exemplar"] ?>">
                                        <button type="submit" class="botao botao_perigo botao_pequeno" onclick="return confirm('Remover este exemplar?')">Remover</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="janela_fundo <?= $janela_aberta ? "aberto" : "" ?>" id="janela_exemplar">
        <div class="janela">
            <div class="janela_topo">
                <h2 class="titulo_secundario"><?= $exemplar["id_exemplar"] ? "Editar exemplar " . $exemplar["id_exemplar"] : "Novo exemplar" ?></h2>
                <button type="button" class="botao_fechar" onclick="fecharJanela('janela_exemplar')" aria-label="Fechar">&times;</button>
            </div>
            <form class="pure-form" method="post">
                <input type="hidden" name="acao" value="salvar_exemplar">
                <input type="hidden" name="id_exemplar" value="<?= $exemplar["id_exemplar"] ?>">
                <div class="linha_campos">
                    <div class="campo">
                        <label for="midia">Mídia <span class="obrigatorio">*</span></label>
                        <select id="midia" name="midia" required>
                            <option value="">Selecione</option>
                            <?php foreach (["DVD", "Blu-ray", "VHS"] as $midia) { ?>
                                <option <?= $midia == $exemplar["midia"] ? "selected" : "" ?>><?= $midia ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="estante_codigo">Estante <span class="obrigatorio">*</span></label>
                        <select id="estante_codigo" name="estante_codigo" required>
                            <option value="">Selecione</option>
                            <?php foreach ($estantes as $estante) { ?>
                                <option value="<?= e($estante["codigo"]) ?>" <?= $estante["codigo"] == $exemplar["estante_codigo"] ? "selected" : "" ?>>
                                    <?= e($estante["codigo"]) ?> · <?= e($estante["setor"]) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="campo">
                    <label for="status">Situação <span class="obrigatorio">*</span></label>
                    <select id="status" name="status">
                        <?php foreach (["Disponível", "Alugado", "Vendido", "Danificado"] as $status) { ?>
                            <option <?= $status == $exemplar["status"] ? "selected" : "" ?>><?= $status ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="linha_campos">
                    <div class="campo">
                        <label for="diaria">Diária (R$) <span class="obrigatorio">*</span></label>
                        <input type="number" id="diaria" name="diaria" step="0.01" min="0" required value="<?= $exemplar["diaria"] ?>">
                    </div>
                    <div class="campo">
                        <label for="preco_venda">Preço de venda (R$) <span class="obrigatorio">*</span></label>
                        <input type="number" id="preco_venda" name="preco_venda" step="0.01" min="0" required value="<?= $exemplar["preco_venda"] ?>">
                    </div>
                </div>
                <div class="acoes_formulario">
                    <button type="submit" class="botao botao_primario">Salvar</button>
                    <button type="button" class="botao botao_secundario" onclick="fecharJanela('janela_exemplar')">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="janela_fundo" id="janela_remover">
        <div class="janela">
            <div class="janela_topo">
                <h2 class="titulo_secundario">Remover filme</h2>
                <button type="button" class="botao_fechar" onclick="fecharJanela('janela_remover')" aria-label="Fechar">&times;</button>
            </div>
            <div class="alerta alerta_erro">
                <strong>Esta ação não pode ser desfeita.</strong>
                O filme "<?= e($filme["titulo"]) ?>" e todos os seus exemplares serão removidos.
            </div>
            <form method="post" class="acoes_formulario" style="margin-top: 18px;">
                <input type="hidden" name="acao" value="remover_filme">
                <button type="submit" class="botao botao_perigo">Remover filme</button>
                <button type="button" class="botao botao_secundario" onclick="fecharJanela('janela_remover')">Cancelar</button>
            </form>
        </div>
    </div>
<?php include("rodape.php"); ?>
