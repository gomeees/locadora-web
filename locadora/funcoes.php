<?php
    function e($texto) {
        return htmlspecialchars($texto ?? "");
    }

    function formatarDinheiro($valor) {
        return "R$ " . number_format($valor, 2, ",", ".");
    }

    function formatarData($data) {
        return date("d/m/Y", strtotime($data));
    }

    function formatarTelefone($telefone) {
        $numeros = preg_replace("/[^0-9]/", "", $telefone);
        return preg_replace("/^([0-9]{2})([0-9]{4,5})([0-9]{4})$/", "($1) $2-$3", $numeros);
    }

    function cpfValido($cpf) {
        if ($cpf == str_repeat($cpf[0], 11)) {
            return false;
        }
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += $cpf[$i] * ($t + 1 - $i);
            }
            if ($cpf[$t] != ($soma * 10) % 11 % 10) {
                return false;
            }
        }
        return true;
    }

    function corEtiqueta($situacao) {
        if ($situacao == "Disponível" || $situacao == "Pago" || $situacao == "Em dia") {
            return "etiqueta_verde";
        }
        if ($situacao == "Alugado" || $situacao == "Em aberto") {
            return "etiqueta_azul";
        }
        if ($situacao == "Vendido") {
            return "etiqueta_amarela";
        }
        return "etiqueta_vermelha";
    }
?>
