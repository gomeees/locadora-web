<?php
    require_once("funcoes.php");
    require_once("consultas_filmes.php");

    $busca = trim($_GET["busca"] ?? "");
    $genero = $_GET["genero"] ?? "";
    $so_disponiveis = ($_GET["disponibilidade"] ?? "") == "disponiveis";

    $todos = listarFilmes($conexao);
    $total_disponiveis = count(array_filter($todos, fn($f) => $f["disponiveis"] > 0));

    $generos = array_unique(array_column($todos, "genero"));
    sort($generos);

    $filmes = array_filter($todos, function ($filme) use ($busca, $genero, $so_disponiveis) {
        if ($busca != "" && mb_stripos($filme["titulo"], $busca) === false) {
            return false;
        }
        if ($genero != "" && $filme["genero"] != $genero) {
            return false;
        }
        if ($so_disponiveis && $filme["disponiveis"] == 0) {
            return false;
        }
        return true;
    });

    $titulo_pagina = "Catálogo";
    include("cabecalho_catalogo.php");
?>
    <main class="pagina">
        <section style="position: relative; overflow: hidden; background: #1e3a5f; color: #ffffff; border-radius: 10px; padding: 48px 24px; margin-bottom: 20px; text-align: center;">
            <div style="position: absolute; left: 0; right: 0; top: 0; height: 12px; background: repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.28) 0 16px, transparent 16px 32px);"></div>
            <div style="position: absolute; left: 0; right: 0; bottom: 0; height: 12px; background: repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.28) 0 16px, transparent 16px 32px);"></div>
            <h1 class="titulo" style="color: #ffffff; margin: 0 0 8px;">Catálogo de filmes</h1>
            <p style="color: #dbe4f0; margin: 0 0 18px; font-size: 16px;">Veja o que está disponível para locação na loja.</p>
            <span style="display: inline-block; background: #f2c94c; color: #1e3a5f; font-weight: 700; padding: 6px 18px; border-radius: 999px;"><?= $total_disponiveis ?> de <?= count($todos) ?> títulos disponíveis agora</span>
        </section>

        <form class="pure-form container" method="get" style="margin-bottom: 20px;">
            <div class="filtros">
                <div class="campo">
                    <label for="busca">Buscar por título</label>
                    <input type="text" id="busca" name="busca" placeholder="Digite o nome do filme" value="<?= e($busca) ?>">
                </div>
                <div class="campo">
                    <label for="genero">Gênero</label>
                    <select id="genero" name="genero">
                        <option value="">Todos</option>
                        <?php foreach ($generos as $item) { ?>
                            <option <?= $item == $genero ? "selected" : "" ?>><?= e($item) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="campo">
                    <label for="disponibilidade">Disponibilidade</label>
                    <select id="disponibilidade" name="disponibilidade">
                        <option value="">Todos</option>
                        <option value="disponiveis" <?= $so_disponiveis ? "selected" : "" ?>>Somente disponíveis</option>
                    </select>
                </div>
            </div>
            <div class="acoes_formulario">
                <button type="submit" class="botao botao_primario">Filtrar</button>
                <a href="catalogo.php" class="botao botao_secundario">Limpar</a>
            </div>
        </form>

        <?php if (count($filmes) == 0) { ?>
            <p class="texto_suave">Nenhum filme encontrado com esses filtros.</p>
        <?php } else { ?>
            <section class="grade_filmes">
                <?php foreach ($filmes as $filme) { ?>
                    <article class="card_filme" <?= $filme["disponiveis"] == 0 ? 'style="opacity: 0.6;"' : "" ?>>
                        <div class="poster">
                            <?php if ($filme["imagem_url"]) { ?>
                                <img src="<?= e($filme["imagem_url"]) ?>" alt="Pôster de <?= e($filme["titulo"]) ?>">
                            <?php } else { ?>
                                Sem imagem
                            <?php } ?>
                        </div>
                        <h3><?= e($filme["titulo"]) ?></h3>
                        <p class="info_filme"><?= e($filme["ano"]) ?> · <?= e($filme["genero"]) ?> · <?= e($filme["classificacao"]) ?></p>
                        <div class="rodape_card" style="flex-direction: column; align-items: stretch; gap: 8px;">
                            <?php if ($filme["disponiveis"] > 0) { ?>
                                <span class="etiqueta etiqueta_verde" style="align-self: flex-start;"><?= $filme["disponiveis"] ?> <?= $filme["disponiveis"] == 1 ? "disponível" : "disponíveis" ?></span>
                            <?php } else { ?>
                                <span class="etiqueta etiqueta_vermelha" style="align-self: flex-start;">Indisponível</span>
                            <?php } ?>
                            <a href="catalogo_filme.php?id=<?= $filme["id_filme"] ?>" class="botao botao_secundario botao_pequeno">Informações</a>
                        </div>
                    </article>
                <?php } ?>
            </section>
        <?php } ?>
    </main>
<?php include("rodape.php"); ?>
