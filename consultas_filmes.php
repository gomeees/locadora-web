<?php
    require_once("conexao.php");

    function listarFilmes($conexao) {
        $sql = "SELECT f.*,
                       (SELECT COUNT(*) FROM exemplares e
                        WHERE e.filme_id = f.id_filme AND e.status = 'Disponível') AS disponiveis
                FROM filmes f
                ORDER BY f.titulo";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function buscarFilme($conexao, $id) {
        $sql = "SELECT * FROM filmes WHERE id_filme = ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$id]);
        return mysqli_fetch_assoc($resultado);
    }

    function inserirFilme($conexao, $filme) {
        $sql = "INSERT INTO filmes (titulo, ano, diretor, pais, genero, duracao_min, classificacao, sinopse, imagem_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        mysqli_execute_query($conexao, $sql, [
            $filme["titulo"], $filme["ano"], $filme["diretor"], $filme["pais"], $filme["genero"],
            $filme["duracao_min"], $filme["classificacao"], $filme["sinopse"], $filme["imagem_url"]
        ]);
    }

    function editarFilme($conexao, $id, $filme) {
        $sql = "UPDATE filmes SET titulo = ?, ano = ?, diretor = ?, pais = ?, genero = ?,
                       duracao_min = ?, classificacao = ?, sinopse = ?, imagem_url = ?
                WHERE id_filme = ?";
        mysqli_execute_query($conexao, $sql, [
            $filme["titulo"], $filme["ano"], $filme["diretor"], $filme["pais"], $filme["genero"],
            $filme["duracao_min"], $filme["classificacao"], $filme["sinopse"], $filme["imagem_url"], $id
        ]);
    }

    function deletarFilme($conexao, $id) {
        mysqli_execute_query($conexao, "DELETE FROM filmes WHERE id_filme = ?", [$id]);
    }
?>
