<?php
    require_once("conexao.php");
    require_once("consultas_exemplares.php");

    function registrarVenda($conexao, $cliente_id, $exemplar_id, $forma_pagamento) {
        $exemplar = buscarExemplar($conexao, $exemplar_id);

        $sql = "INSERT INTO vendas (cliente_id, exemplar_id, data_venda, valor, forma_pagamento)
                VALUES (?, ?, NOW(), ?, ?)";
        mysqli_execute_query($conexao, $sql, [$cliente_id, $exemplar_id, $exemplar["preco_venda"], $forma_pagamento]);

        mysqli_execute_query($conexao, "UPDATE exemplares SET status = 'Vendido' WHERE id_exemplar = ?", [$exemplar_id]);
    }
?>
