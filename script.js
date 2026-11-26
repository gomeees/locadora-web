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

marcarMenuAtivo();
