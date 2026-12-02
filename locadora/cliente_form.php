<?php
    require_once("funcoes.php");
    require_once("consultas_clientes.php");

    $id = $_GET["id"] ?? 0;
    $erro = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cliente = $_POST;
        $cliente["telefone"] = formatarTelefone($cliente["telefone"]);

        if (!cpfValido($cliente["cpf"])) {
            $erro = "CPF inválido.";
        } elseif (cpfOuEmailRepetido($conexao, $cliente["cpf"], $cliente["email"], $id)) {
            $erro = "Já existe outro cliente com este CPF ou e-mail.";
        } else {
            if ($id) {
                editarCliente($conexao, $id, $cliente);
            } else {
                inserirCliente($conexao, $cliente);
            }
            header("Location: clientes.php");
            exit;
        }
    } elseif ($id) {
        $cliente = buscarCliente($conexao, $id);
    } else {
        $cliente = ["nome" => "", "cpf" => "", "data_nascimento" => "", "email" => "", "telefone" => ""];
    }

    $pagina = "clientes";
    include("cabecalho.php");
?>
    <main class="pagina">
        <a href="clientes.php" class="voltar">&larr; Voltar para clientes</a>
        <div class="topo_pagina">
            <h1 class="titulo"><?= $id ? "Editar cliente" : "Cadastrar cliente" ?></h1>
        </div>

        <?php if ($erro != "") { ?>
            <div class="alerta alerta_erro" style="margin-bottom: 18px;"><?= $erro ?></div>
        <?php } ?>

        <form class="pure-form container" style="max-width: 720px;" method="post">
            <div class="campo">
                <label for="nome">Nome completo <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" maxlength="150" required value="<?= e($cliente["nome"]) ?>">
            </div>
            <div class="linha_campos">
                <div class="campo">
                    <label for="cpf">CPF (só números) <span class="obrigatorio">*</span></label>
                    <input type="text" id="cpf" name="cpf" maxlength="11" pattern="[0-9]{11}" placeholder="00000000000" required value="<?= e($cliente["cpf"]) ?>">
                </div>
                <div class="campo">
                    <label for="data_nascimento">Data de nascimento <span class="obrigatorio">*</span></label>
                    <input type="date" id="data_nascimento" name="data_nascimento" required value="<?= e($cliente["data_nascimento"]) ?>">
                </div>
            </div>
            <div class="linha_campos">
                <div class="campo">
                    <label for="email">E-mail <span class="obrigatorio">*</span></label>
                    <input type="email" id="email" name="email" maxlength="150" required value="<?= e($cliente["email"]) ?>">
                </div>
                <div class="campo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" maxlength="20" pattern="\(?[0-9]{2}\)? ?[0-9]{4,5}-?[0-9]{4}" placeholder="(00) 00000-0000" value="<?= e($cliente["telefone"]) ?>">
                </div>
            </div>
            <div class="acoes_formulario">
                <button type="submit" class="botao botao_primario">Salvar cliente</button>
                <a href="clientes.php" class="botao botao_secundario">Cancelar</a>
            </div>
        </form>
    </main>
<?php include("rodape.php"); ?>
