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
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($resultado);
    }

    function inserirFilme($conexao, $filme) {
        $sql = "INSERT INTO filmes (titulo, ano, diretor, pais, genero, duracao_min, classificacao, sinopse, imagem_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sisssisss",
            $filme["titulo"],
            $filme["ano"],
            $filme["diretor"],
            $filme["pais"],
            $filme["genero"],
            $filme["duracao_min"],
            $filme["classificacao"],
            $filme["sinopse"],
            $filme["imagem_url"]
        );
        mysqli_stmt_execute($stmt);
    }

    function editarFilme($conexao, $id, $filme) {
        $sql = "UPDATE filmes SET titulo = ?, ano = ?, diretor = ?, pais = ?, genero = ?,
                       duracao_min = ?, classificacao = ?, sinopse = ?, imagem_url = ?
                WHERE id_filme = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sisssisssi",
            $filme["titulo"],
            $filme["ano"],
            $filme["diretor"],
            $filme["pais"],
            $filme["genero"],
            $filme["duracao_min"],
            $filme["classificacao"],
            $filme["sinopse"],
            $filme["imagem_url"],
            $id
        );
        mysqli_stmt_execute($stmt);
    }

    function deletarFilme($conexao, $id) {
        $sql = "DELETE FROM filmes WHERE id_filme = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
?>