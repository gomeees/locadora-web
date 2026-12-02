<?php
    require_once("funcoes.php");
    require_once("consultas_clientes.php");
    require_once("consultas_exemplares.php");
    require_once("consultas_locacoes.php");
    require_once("consultas_vendas.php");

    $erro = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cliente_id = $_POST["cliente_id"];
        $exemplar_id = $_POST["exemplar_id"];
        $exemplar = buscarExemplar($conexao, $exemplar_id);

        if (!$exemplar || $exemplar["status"] != "Disponível") {
            $erro = "Este exemplar não está disponível.";
        } elseif ($_POST["tipo_operacao"] == "venda") {
            registrarVenda($conexao, $cliente_id ?: null, $exemplar_id, $_POST["forma_pagamento"]);
        } elseif ($cliente_id == "") {
            $erro = "Selecione o cliente da locação.";
        } elseif (clienteTemAtraso($conexao, $cliente_id)) {
            $erro = "Este cliente tem devolução em atraso e não pode fazer novas locações.";
        } elseif ((int) $_POST["qtd_dias"] < 1) {
            $erro = "Informe pelo menos 1 dia de locação.";
        } else {
            registrarLocacao($conexao, $cliente_id, $exemplar_id, $_POST["qtd_dias"]);
        }

        if ($erro == "") {
            header("Location: locacoes.php");
            exit;
        }
    }

    $clientes = listarClientes($conexao);
    $exemplares = listarExemplaresDisponiveis($conexao);

    $pagina = "locacoes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="locacoes.php" class="voltar">&larr; Voltar para locações e vendas</a>
        <div class="topo_pagina">
            <h1 class="titulo" id="titulo_operacao">Registrar locação</h1>
        </div>

        <?php if ($erro != "") { ?>
            <div class="alerta alerta_erro" style="margin-bottom: 18px;"><?= $erro ?></div>
        <?php } ?>

        <div class="grade_formulario">
            <form class="pure-form container" method="post" oninput="atualizarResumo()">
                <div class="campo">
                    <span class="rotulo">Tipo de operação</span>
                    <div class="opcoes_radio">
                        <label><input type="radio" name="tipo_operacao" value="locacao" checked> Locação</label>
                        <label><input type="radio" name="tipo_operacao" value="venda"> Venda</label>
                    </div>
                </div>
                <div class="campo">
                    <label for="cliente_id">Cliente <span class="so_venda oculto texto_suave">(opcional)</span></label>
                    <select id="cliente_id" name="cliente_id">
                        <option value="">Selecione o cliente</option>
                        <?php foreach ($clientes as $cliente) { ?>
                            <option value="<?= $cliente["id_cliente"] ?>"><?= e($cliente["nome"]) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="campo">
                    <label for="exemplar_id">Exemplar (apenas disponíveis)</label>
                    <select id="exemplar_id" name="exemplar_id" required>
                        <option value="">Selecione o exemplar</option>
                        <?php foreach ($exemplares as $exemplar) { ?>
                            <option value="<?= $exemplar["id_exemplar"] ?>" data-diaria="<?= $exemplar["diaria"] ?>" data-preco="<?= $exemplar["preco_venda"] ?>">
                                <?= e($exemplar["titulo"]) ?> · <?= $exemplar["id_exemplar"] ?> (<?= $exemplar["midia"] ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="campo so_locacao">
                    <label for="qtd_dias">Quantidade de dias</label>
                    <input type="number" id="qtd_dias" name="qtd_dias" min="1" value="1" required>
                </div>
                <div class="campo so_venda oculto">
                    <label for="forma_pagamento">Forma de pagamento</label>
                    <select id="forma_pagamento" name="forma_pagamento">
                        <option>Dinheiro</option>
                        <option>Pix</option>
                        <option>Cartão de débito</option>
                        <option>Cartão de crédito</option>
                    </select>
                </div>
                <div class="acoes_formulario">
                    <button type="submit" class="botao botao_primario">Confirmar</button>
                    <a href="locacoes.php" class="botao botao_secundario">Cancelar</a>
                </div>
            </form>
            <section class="container">
                <h2 class="titulo_secundario">Resumo</h2>
                <ul class="resumo">
                    <li class="so_locacao"><span>Diária</span><span id="resumo_diaria">R$ 0,00</span></li>
                    <li class="so_locacao"><span>Dias</span><span id="resumo_dias">1</span></li>
                    <li class="so_locacao"><span>Devolução prevista</span><span id="resumo_devolucao">-</span></li>
                    <li class="so_venda oculto"><span>Preço de venda</span><span id="resumo_preco">R$ 0,00</span></li>
                    <li class="resumo_total"><span>Total</span><span id="resumo_total">R$ 0,00</span></li>
                </ul>
            </section>
        </div>
    </main>
<?php include("rodape.php"); ?>
