<?php
    require_once("funcoes.php");
    require_once("consultas_filmes.php");

    $filmes = listarFilmes($conexao);

    $pagina = "filmes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <div class="topo_pagina">
            <h1 class="titulo">Filmes</h1>
            <div class="grupo_botoes">
                <a href="estantes.php" class="botao botao_secundario">Gerenciar estantes</a>
                <a href="filme_form.php" class="botao botao_primario">Cadastrar filme</a>
            </div>
        </div>

        <section class="grade_filmes">
            <?php foreach ($filmes as $filme) { ?>
                <article class="card_filme">
                    <div class="poster">
                        <?php if ($filme["imagem_url"]) { ?>
                            <img src="<?= e($filme["imagem_url"]) ?>" alt="Pôster de <?= e($filme["titulo"]) ?>">
                        <?php } else { ?>
                            Sem imagem
                        <?php } ?>
                    </div>
                    <h3><?= e($filme["titulo"]) ?></h3>
                    <p class="info_filme"><?= $filme["ano"] ?> · <?= e($filme["genero"]) ?> · <?= e($filme["classificacao"]) ?></p>
                    <div class="rodape_card">
                        <?php if ($filme["disponiveis"] > 0) { ?>
                            <span class="etiqueta etiqueta_verde">Disponível</span>
                        <?php } else { ?>
                            <span class="etiqueta etiqueta_vermelha">Indisponível</span>
                        <?php } ?>
                        <a href="filme_detalhes.php?id=<?= $filme["id_filme"] ?>" class="botao botao_secundario botao_pequeno">Detalhes</a>
                    </div>
                </article>
            <?php } ?>
        </section>
    </main>
<?php include("rodape.php"); ?>
