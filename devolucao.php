<?php
    require_once("funcoes.php");
    require_once("consultas_locacoes.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $locacao = buscarLocacao($conexao, $_POST["locacao_id"]);
        if ($locacao && $locacao["data_devolucao"] === null) {
            registrarDevolucao($conexao, $locacao, $_POST["forma_pagamento"]);
        }
        header("Location: locacoes.php");
        exit;
    }

    $locacao = null;
    if (isset($_GET["locacao_id"])) {
        $locacao = buscarLocacao($conexao, $_GET["locacao_id"]);
    }
    $em_aberto = listarLocacoesEmAberto($conexao);

    $pagina = "locacoes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="locacoes.php" class="voltar">&larr; Voltar para locações e vendas</a>
        <div class="topo_pagina">
            <h1 class="titulo">Registrar devolução</h1>
        </div>

        <div class="grade_formulario">
            <form class="pure-form container" method="post">
                <div class="campo">
                    <label for="locacao_id">Locação em aberto</label>
                    <select id="locacao_id" name="locacao_id" required onchange="location.href = 'devolucao.php?locacao_id=' + this.value">
                        <option value="">Selecione a locação</option>
                        <?php foreach ($em_aberto as $item) { ?>
                            <option value="<?= $item["id_locacao"] ?>" <?= $locacao && $item["id_locacao"] == $locacao["id_locacao"] ? "selected" : "" ?>>
                                <?= e($item["titulo"]) ?> · <?= $item["exemplar_id"] ?> — <?= e($item["cliente"]) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="campo">
                    <label for="forma_pagamento">Forma de pagamento</label>
                    <select id="forma_pagamento" name="forma_pagamento">
                        <option>Dinheiro</option>
                        <option>Pix</option>
                        <option>Cartão de débito</option>
                        <option>Cartão de crédito</option>
                    </select>
                </div>
                <div class="acoes_formulario">
                    <button type="submit" class="botao botao_primario">Confirmar devolução</button>
                    <a href="locacoes.php" class="botao botao_secundario">Cancelar</a>
                </div>
            </form>

            <section class="container">
                <h2 class="titulo_secundario">Dados da locação</h2>
                <?php if ($locacao) { ?>
                    <ul class="resumo">
                        <li><span>Cliente</span><span><?= e($locacao["cliente"]) ?></span></li>
                        <li><span>Exemplar</span><span><?= e($locacao["titulo"]) ?> · <?= $locacao["exemplar_id"] ?></span></li>
                        <li><span>Retirada</span><span><?= formatarData($locacao["data_retirada"]) ?></span></li>
                        <li><span>Devolução prevista</span><span><?= formatarData($locacao["data_prevista_devolucao"]) ?></span></li>
                        <li><span>Valor da locação</span><span><?= formatarDinheiro($locacao["valor_total"]) ?></span></li>
                        <li><span>Multa (<?= $locacao["dias_atraso"] ?> dias de atraso)</span><span><?= formatarDinheiro($locacao["multa"]) ?></span></li>
                        <li class="resumo_total"><span>Total a pagar</span><span><?= formatarDinheiro($locacao["valor_total"] + $locacao["multa"]) ?></span></li>
                    </ul>
                <?php } else { ?>
                    <p class="texto_suave">Selecione uma locação para ver os valores.</p>
                <?php } ?>
            </section>
        </div>
    </main>
<?php include("rodape.php"); ?>
