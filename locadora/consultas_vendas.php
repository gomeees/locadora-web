<?php
    require_once("conexao.php");
    require_once("consultas_exemplares.php");

    function registrarVenda($conexao, $cliente_id, $exemplar_id, $forma_pagamento) {
        $exemplar = buscarExemplar($conexao, $exemplar_id);

        $sql = "INSERT INTO vendas (cliente_id, exemplar_id, data_venda, valor, forma_pagamento)
                VALUES (?, ?, NOW(), ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "iids", $cliente_id, $exemplar_id, $exemplar["preco_venda"], $forma_pagamento);
        mysqli_stmt_execute($stmt);

        $sql_update = "UPDATE exemplares SET status = 'Vendido' WHERE id_exemplar = ?";
        $stmt_update = mysqli_prepare($conexao, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "i", $exemplar_id);
        mysqli_stmt_execute($stmt_update);
    }
?>