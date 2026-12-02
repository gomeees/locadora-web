<?php
    require_once("funcoes.php");
    require_once("consultas_filmes.php");
    require_once("consultas_exemplares.php");

    $id = (int) ($_GET["id"] ?? 0);
    $filme = buscarFilme($conexao, $id);

    if (!$filme) {
        header("Location: catalogo.php");
        exit;
    }

    $disponiveis = array_filter(listarExemplaresDoFilme($conexao, $id), fn($item) => $item["status"] == "Disponível");

    $titulo_pagina = $filme["titulo"];
    include("cabecalho_catalogo.php");
?>
    <main class="pagina">
        <a href="catalogo.php" class="voltar">&larr; Voltar para o catálogo</a>
        <div class="topo_pagina">
            <h1 class="titulo"><?= e($filme["titulo"]) ?></h1>
            <?php if (count($disponiveis) > 0) { ?>
                <span class="etiqueta etiqueta_verde"><?= count($disponiveis) ?> <?= count($disponiveis) == 1 ? "exemplar disponível" : "exemplares disponíveis" ?></span>
            <?php } else { ?>
                <span class="etiqueta etiqueta_vermelha">Indisponível no momento</span>
            <?php } ?>
        </div>

        <section class="container detalhes_filme">
            <div class="poster">
                <?php if ($filme["imagem_url"]) { ?>
                    <img src="<?= e($filme["imagem_url"]) ?>" alt="Pôster de <?= e($filme["titulo"]) ?>">
                <?php } else { ?>
                    Sem imagem
                <?php } ?>
            </div>
            <div class="detalhes_dados">
                <div class="dado"><span>Ano de lançamento</span><strong><?= e($filme["ano"]) ?></strong></div>
                <div class="dado"><span>Diretor</span><strong><?= e($filme["diretor"]) ?></strong></div>
                <div class="dado"><span>País de origem</span><strong><?= e($filme["pais"]) ?></strong></div>
                <div class="dado"><span>Gênero</span><strong><?= e($filme["genero"]) ?></strong></div>
                <div class="dado"><span>Duração</span><strong><?= e($filme["duracao_min"]) ?> min</strong></div>
                <div class="dado"><span>Classificação indicativa</span><strong><span class="etiqueta etiqueta_vermelha"><?= e($filme["classificacao"]) ?></span></strong></div>
                <div class="dado dado_largo">
                    <span>Sinopse</span>
                    <p><?= $filme["sinopse"] ? e($filme["sinopse"]) : "Sinopse não cadastrada." ?></p>
                </div>
            </div>
        </section>

        <section class="container">
            <h2 class="titulo_secundario">Disponível para locação</h2>
            <?php if (count($disponiveis) == 0) { ?>
                <p class="texto_suave">No momento não há exemplares disponíveis deste filme.</p>
            <?php } else { ?>
                <div class="tabela_rolagem">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>Mídia</th>
                                <th>Diária</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($disponiveis as $item) { ?>
                                <tr>
                                    <td><?= e($item["midia"]) ?></td>
                                    <td><?= formatarDinheiro($item["diaria"]) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </section>
    </main>
<?php include("rodape.php"); ?>
