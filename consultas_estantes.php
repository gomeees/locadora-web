<?php
    require_once("conexao.php");

    function listarEstantes($conexao) {
        $sql = "SELECT s.*,
                       (SELECT COUNT(*) FROM exemplares e WHERE e.estante_codigo = s.codigo) AS total_exemplares
                FROM estantes s
                ORDER BY s.codigo";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function buscarEstante($conexao, $codigo) {
        $sql = "SELECT * FROM estantes WHERE codigo = ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$codigo]);
        return mysqli_fetch_assoc($resultado);
    }

    function inserirEstante($conexao, $codigo, $setor) {
        $sql = "INSERT INTO estantes (codigo, setor) VALUES (?, ?)";
        mysqli_execute_query($conexao, $sql, [$codigo, $setor]);
    }

    function editarEstante($conexao, $codigo, $setor) {
        $sql = "UPDATE estantes SET setor = ? WHERE codigo = ?";
        mysqli_execute_query($conexao, $sql, [$setor, $codigo]);
    }

    function deletarEstante($conexao, $codigo) {
        mysqli_execute_query($conexao, "DELETE FROM estantes WHERE codigo = ?", [$codigo]);
    }
?>
