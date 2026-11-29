<?php
    require_once("funcoes.php");
    require_once("consultas_locacoes.php");

    $operacoes = listarOperacoes($conexao);

    $pagina = "locacoes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <div class="topo_pagina">
            <h1 class="titulo">Locações e vendas</h1>
            <div class="grupo_botoes">
                <a href="nova_operacao.php" class="botao botao_primario">Nova Locação/Venda</a>
                <a href="devolucao.php" class="botao botao_secundario">Registrar devolução</a>
            </div>
        </div>

        <section class="container">
            <div class="cabecalho_container">
                <h2 class="titulo_secundario">Histórico</h2>
            </div>
            <div class="tabela_rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Exemplar</th>
                            <th>Cliente</th>
                            <th>Valor</th>
                            <th>Pagamento</th>
                            <th>Situação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($operacoes as $operacao) { ?>
                            <tr>
                                <td><?= formatarData($operacao["data"]) ?></td>
                                <td><?= $operacao["tipo"] ?></td>
                                <td><?= e($operacao["titulo"]) ?> · <?= $operacao["exemplar_id"] ?></td>
                                <td><?= e($operacao["cliente"]) ?></td>
                                <td><?= formatarDinheiro($operacao["valor"]) ?></td>
                                <td><?= $operacao["forma_pagamento"] ?></td>
                                <td><span class="etiqueta <?= corEtiqueta($operacao["situacao"]) ?>"><?= $operacao["situacao"] ?></span></td>
                                <td class="acoes">
                                    <?php if ($operacao["situacao"] != "Pago") { ?>
                                        <a href="devolucao.php?locacao_id=<?= $operacao["id"] ?>" class="botao botao_secundario botao_pequeno">Devolver</a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
<?php include("rodape.php"); ?>
