<?php
    require_once("funcoes.php");
    require_once("consultas_clientes.php");

    $clientes = listarClientes($conexao);

    $pagina = "clientes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <div class="topo_pagina">
            <h1 class="titulo">Clientes</h1>
            <a href="cliente_form.php" class="botao botao_primario">Cadastrar cliente</a>
        </div>

        <section class="container">
            <div class="tabela_rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Nascimento</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Situação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente) { ?>
                            <tr>
                                <td><?= e($cliente["nome"]) ?></td>
                                <td><?= $cliente["cpf"] ?></td>
                                <td><?= formatarData($cliente["data_nascimento"]) ?></td>
                                <td><?= e($cliente["email"]) ?></td>
                                <td><?= e($cliente["telefone"]) ?></td>
                                <td>
                                    <?php if ($cliente["atrasos"] > 0) { ?>
                                        <span class="etiqueta etiqueta_vermelha"><?= $cliente["atrasos"] ?> em atraso</span>
                                    <?php } else { ?>
                                        <span class="etiqueta etiqueta_verde">Em dia</span>
                                    <?php } ?>
                                </td>
                                <td><a href="cliente_form.php?id=<?= $cliente["id_cliente"] ?>" class="botao botao_secundario botao_pequeno">Editar</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
<?php include("rodape.php"); ?>
