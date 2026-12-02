<?php
    require_once("conexao.php");

    function listarExemplaresDoFilme($conexao, $filme_id) {
        $sql = "SELECT e.*, s.setor
                FROM exemplares e
                JOIN estantes s ON s.codigo = e.estante_codigo
                WHERE e.filme_id = ?
                ORDER BY e.id_exemplar";
        $resultado = mysqli_execute_query($conexao, $sql, [$filme_id]);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function listarExemplaresDisponiveis($conexao) {
        $sql = "SELECT e.*, f.titulo
                FROM exemplares e
                JOIN filmes f ON f.id_filme = e.filme_id
                WHERE e.status = 'Disponível'
                ORDER BY f.titulo";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function buscarExemplar($conexao, $id) {
        $sql = "SELECT * FROM exemplares WHERE id_exemplar = ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$id]);
        return mysqli_fetch_assoc($resultado);
    }

    function contarExemplares($conexao, $status) {
        $sql = "SELECT COUNT(*) AS total FROM exemplares WHERE status = ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$status]);
        return mysqli_fetch_assoc($resultado)["total"];
    }

    function inserirExemplar($conexao, $filme_id, $exemplar) {
        $sql = "INSERT INTO exemplares (filme_id, estante_codigo, midia, status, diaria, preco_venda)
                VALUES (?, ?, ?, ?, ?, ?)";
        mysqli_execute_query($conexao, $sql, [
            $filme_id, $exemplar["estante_codigo"], $exemplar["midia"],
            $exemplar["status"], $exemplar["diaria"], $exemplar["preco_venda"]
        ]);
    }

    function editarExemplar($conexao, $id, $exemplar) {
        $sql = "UPDATE exemplares SET estante_codigo = ?, midia = ?, status = ?, diaria = ?, preco_venda = ?
                WHERE id_exemplar = ?";
        mysqli_execute_query($conexao, $sql, [
            $exemplar["estante_codigo"], $exemplar["midia"], $exemplar["status"],
            $exemplar["diaria"], $exemplar["preco_venda"], $id
        ]);
    }

    function deletarExemplar($conexao, $id) {
        mysqli_execute_query($conexao, "DELETE FROM exemplares WHERE id_exemplar = ?", [$id]);
    }

    function filmeTemExemplarAlugado($conexao, $filme_id) {
        $sql = "SELECT COUNT(*) AS total FROM exemplares WHERE filme_id = ? AND status = 'Alugado'";
        $resultado = mysqli_execute_query($conexao, $sql, [$filme_id]);
        return mysqli_fetch_assoc($resultado)["total"] > 0;
    }
?>
