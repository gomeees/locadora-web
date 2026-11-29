// ==========================================================
// Rewind Locadora - scripts de efeitos visuais
// (as funcionalidades de dados serão implementadas depois)
// ==========================================================

// 1. Marca no menu a página atual (usa o atributo data-pagina do <body>)
function marcarMenuAtivo() {
    const paginaAtual = document.body.dataset.pagina;
    const links = document.querySelectorAll(".opcoes a");

    links.forEach(function (link) {
        if (link.dataset.pagina === paginaAtual) {
            link.classList.add("ativo");
        }
    });
}

// 2. Menu recolhível em telas pequenas
function alternarMenu() {
    document.getElementById("menu_cabecalho").classList.toggle("aberto");
}

// 3. Modo noturno (preferência salva no navegador)
function alternarTema() {
    const botao = document.getElementById("botao_tema");
    const estaNoturno = document.body.classList.toggle("modo_noturno");

    botao.textContent = estaNoturno ? "Modo Claro" : "Modo Noturno";
    localStorage.setItem("tema_preferido", estaNoturno ? "noturno" : "claro");
}

if (localStorage.getItem("tema_preferido") === "noturno") {
    document.body.classList.add("modo_noturno");
    document.getElementById("botao_tema").textContent = "Modo Claro";
}

// 4. Janelas
function abrirJanela(id) {
    document.getElementById(id).classList.add("aberto");
}

function fecharJanela(id) {
    document.getElementById(id).classList.remove("aberto");
}

// 5. Tela de locação/venda
function alternarTipoOperacao() {
    const marcado = document.querySelector('input[name="tipo_operacao"]:checked');
    if (!marcado) return;

    const ehLocacao = marcado.value === "locacao";

    document.querySelectorAll(".so_locacao").forEach(function (elemento) {
        elemento.classList.toggle("oculto", !ehLocacao);
    });

    document.querySelectorAll(".so_venda").forEach(function (elemento) {
        elemento.classList.toggle("oculto", ehLocacao);
    });

    document.getElementById("titulo_operacao").textContent = ehLocacao ? "Registrar locação" : "Registrar venda";
}

document.querySelectorAll('input[name="tipo_operacao"]').forEach(function (radio) {
    radio.addEventListener("change", alternarTipoOperacao);
});

// 6. Ano dinâmico no rodapé
document.getElementById("ano").textContent = new Date().getFullYear();

function reais(valor) {
    return valor.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function atualizarResumo() {
    const exemplar = document.getElementById("exemplar_id").selectedOptions[0];
    const diaria = Number(exemplar.dataset.diaria || 0);
    const preco = Number(exemplar.dataset.preco || 0);
    const dias = Number(document.getElementById("qtd_dias").value);
    const ehLocacao = document.querySelector('input[name="tipo_operacao"]:checked').value === "locacao";

    const devolucao = new Date();
    devolucao.setDate(devolucao.getDate() + dias);

    document.getElementById("resumo_diaria").textContent = reais(diaria);
    document.getElementById("resumo_dias").textContent = dias;
    document.getElementById("resumo_devolucao").textContent = devolucao.toLocaleDateString("pt-BR");
    document.getElementById("resumo_preco").textContent = reais(preco);
    document.getElementById("resumo_total").textContent = reais(ehLocacao ? diaria * dias : preco);
}

marcarMenuAtivo();
