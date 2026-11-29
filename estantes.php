<?php
    require_once("funcoes.php");
    require_once("consultas_estantes.php");

    $erro = "";
    $estante = ["codigo" => "", "setor" => ""];
    $editando = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $acao = $_POST["acao"];
        $codigo = $_POST["codigo"];

        if ($acao == "remover") {
            deletarEstante($conexao, $codigo);
        } elseif ($acao == "editar") {
            editarEstante($conexao, $codigo, $_POST["setor"]);
        } elseif (buscarEstante($conexao, $codigo)) {
            $erro = "Já existe uma estante com o código $codigo.";
            $estante = $_POST;
        } else {
            inserirEstante($conexao, $codigo, $_POST["setor"]);
        }

        if ($erro == "") {
            header("Location: estantes.php");
            exit;
        }
    }

    $janela_aberta = isset($_GET["estante"]) || $erro != "";
    if (isset($_GET["estante"]) && $_GET["estante"] != "novo") {
        $estante = buscarEstante($conexao, $_GET["estante"]);
        $editando = true;
    }

    $estantes = listarEstantes($conexao);

    $pagina = "filmes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="filmes.php" class="voltar">&larr; Voltar para filmes</a>
        <div class="topo_pagina">
            <div>
                <h1 class="titulo">Estantes</h1>
                <p class="subtitulo">Locais físicos da loja onde os exemplares ficam guardados.</p>
            </div>
            <a href="estantes.php?estante=novo" class="botao botao_primario">Cadastrar estante</a>
        </div>

        <section class="container">
            <div class="tabela_rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Setor</th>
                            <th>Exemplares</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estantes as $item) { ?>
                            <tr>
                                <td><strong><?= e($item["codigo"]) ?></strong></td>
                                <td><?= e($item["setor"]) ?></td>
                                <td><?= $item["total_exemplares"] ?></td>
                                <td class="acoes">
                                    <a href="estantes.php?estante=<?= e($item["codigo"]) ?>" class="botao botao_secundario botao_pequeno">Editar</a>
                                    <?php if ($item["total_exemplares"] == 0) { ?>
                                        <form method="post" style="display: inline;">
                                            <input type="hidden" name="acao" value="remover">
                                            <input type="hidden" name="codigo" value="<?= e($item["codigo"]) ?>">
                                            <button type="submit" class="botao botao_perigo botao_pequeno" onclick="return confirm('Remover esta estante?')">Remover</button>
                                        </form>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="janela_fundo <?= $janela_aberta ? "aberto" : "" ?>" id="janela_estante">
        <div class="janela">
            <div class="janela_topo">
                <h2 class="titulo_secundario"><?= $editando ? "Editar estante" : "Nova estante" ?></h2>
                <button type="button" class="botao_fechar" onclick="fecharJanela('janela_estante')" aria-label="Fechar">&times;</button>
            </div>
            <?php if ($erro != "") { ?>
                <div class="alerta alerta_erro" style="margin-bottom: 18px;"><?= e($erro) ?></div>
            <?php } ?>
            <form class="pure-form" method="post">
                <input type="hidden" name="acao" value="<?= $editando ? "editar" : "cadastrar" ?>">
                <div class="linha_campos">
                    <div class="campo">
                        <label for="codigo">Código <span class="obrigatorio">*</span></label>
                        <input type="text" id="codigo" name="codigo" maxlength="10" required value="<?= e($estante["codigo"]) ?>" <?= $editando ? "readonly" : "" ?>>
                    </div>
                    <div class="campo">
                        <label for="setor">Setor <span class="obrigatorio">*</span></label>
                        <input type="text" id="setor" name="setor" maxlength="50" required value="<?= e($estante["setor"]) ?>">
                    </div>
                </div>
                <div class="acoes_formulario">
                    <button type="submit" class="botao botao_primario">Salvar</button>
                    <button type="button" class="botao botao_secundario" onclick="fecharJanela('janela_estante')">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
<?php include("rodape.php"); ?>
