<?php
    require_once("funcoes.php");
    require_once("consultas_exemplares.php");
    require_once("consultas_locacoes.php");

    $disponiveis = contarExemplares($conexao, "Disponível");
    $alugados = contarExemplares($conexao, "Alugado");
    $em_aberto = listarLocacoesEmAberto($conexao);
    $atrasadas = listarLocacoesAtrasadas($conexao);

    $pagina = "painel";
    include("cabecalho.php");
?>
    <main class="pagina">
        <div class="topo_pagina">
            <h1 class="titulo">Painel</h1>
            <div class="grupo_botoes">
                <a href="nova_operacao.php" class="botao botao_primario">Nova Locação/Venda</a>
                <a href="devolucao.php" class="botao botao_secundario">Registrar devolução</a>
                <a href="filme_form.php" class="botao botao_secundario">Cadastrar filme</a>
            </div>
        </div>

        <section class="indicadores">
            <div class="indicador indicador_verde">
                <span class="indicador_rotulo">Exemplares disponíveis</span>
                <div class="indicador_valor"><?= $disponiveis ?></div>
            </div>
            <div class="indicador indicador_azul">
                <span class="indicador_rotulo">Exemplares alugados</span>
                <div class="indicador_valor"><?= $alugados ?></div>
            </div>
            <div class="indicador indicador_vermelho">
                <span class="indicador_rotulo">Devoluções em atraso</span>
                <div class="indicador_valor"><?= count($atrasadas) ?></div>
            </div>
        </section>

        <div class="grade_2">
            <section class="container">
                <div class="cabecalho_container">
                    <h2 class="titulo_secundario">Filmes alugados</h2>
                    <a href="locacoes.php" class="botao botao_secundario botao_pequeno">Ver todos</a>
                </div>
                <div class="tabela_rolagem">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>Filme</th>
                                <th>Cliente</th>
                                <th>Devolução prevista</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($em_aberto as $locacao) { ?>
                                <tr>
                                    <td><?= e($locacao["titulo"]) ?></td>
                                    <td><?= e($locacao["cliente"]) ?></td>
                                    <td><?= formatarData($locacao["data_prevista_devolucao"]) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="container">
                <div class="cabecalho_container">
                    <h2 class="titulo_secundario">Clientes com devolução pendente</h2>
                    <a href="clientes.php" class="botao botao_secundario botao_pequeno">Ver clientes</a>
                </div>
                <div class="tabela_rolagem">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Filme</th>
                                <th>Atraso</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($atrasadas as $locacao) { ?>
                                <tr>
                                    <td><?= e($locacao["cliente"]) ?></td>
                                    <td><?= e($locacao["titulo"]) ?></td>
                                    <td><span class="etiqueta etiqueta_vermelha"><?= $locacao["dias_atraso"] ?> dias</span></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
<?php include("rodape.php"); ?>
