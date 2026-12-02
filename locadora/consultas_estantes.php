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
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "s", $codigo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($resultado);
    }

    function inserirEstante($conexao, $codigo, $setor) {
        $sql = "INSERT INTO estantes (codigo, setor) VALUES (?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $codigo, $setor);
        mysqli_stmt_execute($stmt);
    }

    function editarEstante($conexao, $codigo, $setor) {
        $sql = "UPDATE estantes SET setor = ? WHERE codigo = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $setor, $codigo);
        mysqli_stmt_execute($stmt);
    }

    function deletarEstante($conexao, $codigo) {
        $sql = "DELETE FROM estantes WHERE codigo = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "s", $codigo);
        mysqli_stmt_execute($stmt);
    }
?>