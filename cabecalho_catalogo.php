<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina ?? "Catálogo") ?> - Rewind Locadora</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css">
    <link rel="stylesheet" href="styles.css" type="text/css">
</head>

<body data-pagina="catalogo">
    <header class="cabecalho">
        <nav>
            <a href="catalogo.php" class="logo">
                <svg width="34" height="26" viewBox="0 0 120 80" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="10" y="28" width="100" height="50" rx="4" fill="#ffffff" />
                    <g transform="rotate(-8 10 25)">
                        <rect x="10" y="10" width="100" height="16" rx="2" fill="#f2c94c" />
                        <polygon points="18,10 28,10 20,26 10,26" fill="#1e3a5f" />
                        <polygon points="40,10 50,10 42,26 32,26" fill="#1e3a5f" />
                        <polygon points="62,10 72,10 64,26 54,26" fill="#1e3a5f" />
                        <polygon points="84,10 94,10 86,26 76,26" fill="#1e3a5f" />
                    </g>
                </svg>
                Rewind Locadora
            </a>
            <button type="button" class="botao_menu" onclick="alternarMenu()" aria-label="Abrir menu">&#9776;</button>
            <div class="menu_cabecalho" id="menu_cabecalho">
                <ul>
                    <li class="opcoes"><a href="catalogo.php" data-pagina="catalogo">Catálogo</a></li>
                </ul>
                <button type="button" id="botao_tema" class="botao_tema" onclick="alternarTema()">Modo Noturno</button>
            </div>
        </nav>
    </header>
