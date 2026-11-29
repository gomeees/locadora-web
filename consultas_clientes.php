<?php
    require_once("conexao.php");

    function listarClientes($conexao) {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM locacoes l
                        WHERE l.cliente_id = c.id_cliente
                          AND l.data_devolucao IS NULL
                          AND l.data_prevista_devolucao < CURDATE()) AS atrasos
                FROM clientes c
                ORDER BY c.nome";
        $resultado = mysqli_query($conexao, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    function buscarCliente($conexao, $id) {
        $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$id]);
        return mysqli_fetch_assoc($resultado);
    }

    function cpfOuEmailRepetido($conexao, $cpf, $email, $id) {
        $sql = "SELECT * FROM clientes WHERE (cpf = ? OR email = ?) AND id_cliente <> ?";
        $resultado = mysqli_execute_query($conexao, $sql, [$cpf, $email, $id]);
        return mysqli_num_rows($resultado) > 0;
    }

    function clienteTemAtraso($conexao, $id) {
        $sql = "SELECT * FROM locacoes
                WHERE cliente_id = ? AND data_devolucao IS NULL AND data_prevista_devolucao < CURDATE()";
        $resultado = mysqli_execute_query($conexao, $sql, [$id]);
        return mysqli_num_rows($resultado) > 0;
    }

    function inserirCliente($conexao, $cliente) {
        $sql = "INSERT INTO clientes (nome, cpf, data_nascimento, email, telefone) VALUES (?, ?, ?, ?, ?)";
        mysqli_execute_query($conexao, $sql, [
            $cliente["nome"], $cliente["cpf"], $cliente["data_nascimento"], $cliente["email"], $cliente["telefone"]
        ]);
    }

    function editarCliente($conexao, $id, $cliente) {
        $sql = "UPDATE clientes SET nome = ?, cpf = ?, data_nascimento = ?, email = ?, telefone = ?
                WHERE id_cliente = ?";
        mysqli_execute_query($conexao, $sql, [
            $cliente["nome"], $cliente["cpf"], $cliente["data_nascimento"], $cliente["email"], $cliente["telefone"], $id
        ]);
    }
?>
