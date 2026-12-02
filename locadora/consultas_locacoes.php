<?php
    require_once("conexao.php");
    require_once("consultas_exemplares.php");

    function buscarLocacao($conexao, $id) {
        $sql = "SELECT l.*, c.nome AS cliente, f.titulo,
                       GREATEST(DATEDIFF(CURDATE(), l.data_prevista_devolucao), 0) AS dias_atraso,
                       GREATEST(DATEDIFF(CURDATE(), l.data_prevista_devolucao), 0) * l.valor_diaria AS multa
                FROM locacoes l
                JOIN clientes c ON c.id_cliente = l.cliente_id
                JOIN exemplares e ON e.id_exemplar = l.exemplar_id
                JOIN filmes f ON f.id_filme = e.filme_id
                WHERE l.id_locacao = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($resultado);
    }

    function listarLocacoesEmAberto($conexao) {
        $sql = "SELECT l.*, c.nome AS cliente, f.titulo
                FROM locacoes l
                JOIN clientes c ON c.id_cliente = l.cliente_id
                JOIN exemplares e ON e.id_exemplar = l.exemplar_id
                JOIN filmes f ON f.id_filme = e.filme_id
                WHERE l.data_devolucao IS NULL
                ORDER BY l.data_prevista_devolucao";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function listarLocacoesAtrasadas($conexao) {
        $sql = "SELECT l.*, c.nome AS cliente, f.titulo,
                       DATEDIFF(CURDATE(), l.data_prevista_devolucao) AS dias_atraso
                FROM locacoes l
                JOIN clientes c ON c.id_cliente = l.cliente_id
                JOIN exemplares e ON e.id_exemplar = l.exemplar_id
                JOIN filmes f ON f.id_filme = e.filme_id
                WHERE l.data_devolucao IS NULL AND l.data_prevista_devolucao < CURDATE()
                ORDER BY l.data_prevista_devolucao";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function registrarLocacao($conexao, $cliente_id, $exemplar_id, $dias) {
        $exemplar = buscarExemplar($conexao, $exemplar_id);
        $diaria = $exemplar["diaria"];
        $total = $diaria * $dias;

        $sql = "INSERT INTO locacoes (cliente_id, exemplar_id, data_retirada, data_prevista_devolucao, valor_diaria, valor_total)
                VALUES (?, ?, NOW(), CURDATE() + INTERVAL ? DAY, ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "iiidd", $cliente_id, $exemplar_id, $dias, $diaria, $total);
        mysqli_stmt_execute($stmt);

        $sql_update = "UPDATE exemplares SET status = 'Alugado' WHERE id_exemplar = ?";
        $stmt_update = mysqli_prepare($conexao, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "i", $exemplar_id);
        mysqli_stmt_execute($stmt_update);
    }

    function registrarDevolucao($conexao, $locacao, $forma_pagamento) {
        $sql = "UPDATE locacoes
                SET data_devolucao = NOW(), valor_multa = ?, valor_total = valor_total + ?,
                    pago = TRUE, forma_pagamento = ?
                WHERE id_locacao = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "ddsi",
            $locacao["multa"],
            $locacao["multa"],
            $forma_pagamento,
            $locacao["id_locacao"]
        );
        mysqli_stmt_execute($stmt);

        $sql_update = "UPDATE exemplares SET status = 'Disponível' WHERE id_exemplar = ?";
        $stmt_update = mysqli_prepare($conexao, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "i", $locacao["exemplar_id"]);
        mysqli_stmt_execute($stmt_update);
    }

    function listarOperacoes($conexao) {
        $sql = "SELECT 'Locação' AS tipo, l.id_locacao AS id, l.data_retirada AS data, f.titulo, l.exemplar_id,
                       c.nome AS cliente, l.valor_total AS valor, l.forma_pagamento,
                       CASE
                           WHEN l.pago THEN 'Pago'
                           WHEN l.data_prevista_devolucao < CURDATE() THEN 'Em atraso'
                           ELSE 'Em aberto'
                       END AS situacao
                FROM locacoes l
                JOIN exemplares e ON e.id_exemplar = l.exemplar_id
                JOIN filmes f ON f.id_filme = e.filme_id
                JOIN clientes c ON c.id_cliente = l.cliente_id
                UNION ALL
                SELECT 'Venda', v.id_venda, v.data_venda, f.titulo, v.exemplar_id,
                       c.nome, v.valor, v.forma_pagamento, 'Pago'
                FROM vendas v
                JOIN exemplares e ON e.id_exemplar = v.exemplar_id
                JOIN filmes f ON f.id_filme = e.filme_id
                LEFT JOIN clientes c ON c.id_cliente = v.cliente_id
                ORDER BY data DESC";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }
?>