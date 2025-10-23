<?php
session_start();

// Se não estiver logado, volta para o início
if (!isset($_SESSION['usuario_id'])) {
    header('Location: inicio.php');
    exit();
}

// Dados do usuário logado
$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$usuario_email = $_SESSION['usuario_email'];
$usuario_foto = $_SESSION['usuario_foto'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8"> <!-- Define a codificação de caracteres -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsividade -->
    <link rel="stylesheet" href="css/style.css"> <!-- Link para o arquivo CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.2/color-thief.umd.js"></script>
</head>

<body>
    <div id="conteudo">
    </div>

    <!-- <div class="loader">
        <span><span></span><span></span><span></span><span></span></span>
        <div class="base">
            <span></span>
            <div class="face"></div>
        </div>
    </div>
    <div class="longfazers">
        <span></span><span></span><span></span><span></span>
    </div> -->

    <!-- Barra de navegação -->
    <div class="navbar" id="navbar">
        <div class="nav-item ni-ativo" id="navbar-inicio"></div>
        <div class="nav-item" id="navbar-pesquisa"></div>
        <div class="nav-item" id="navbar-jogo"></div>
        <div class="nav-item" id="navbar-perfil"></div>
    </div>

</body>

</html>
<script>
    $(document).ready(function() {
        const conteudo = $("#conteudo");
        const navItems = $(".nav-item");

        // Função para carregar página via fetch
        window.carregarPagina = function(url, callback) {
            const conteudo = document.getElementById("conteudo");

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    const slideContainer = document.createElement("div");
                    slideContainer.classList.add("slide-in");
                    slideContainer.innerHTML = html;

                    conteudo.appendChild(slideContainer);

                    // Atualiza histórico SPA
                    let historySPA = JSON.parse(sessionStorage.getItem("historySPA") || "[]");
                    historySPA.push(url);
                    sessionStorage.setItem("historySPA", JSON.stringify(historySPA));

                    setTimeout(() => {
                        conteudo.querySelectorAll(".slide-in:not(:last-child)").forEach(el => el.remove());
                        if (callback) callback(slideContainer);
                    }, 400);
                });
        }

        window.voltarPagina = function() {
            let historySPA = JSON.parse(sessionStorage.getItem("historySPA") || "[]");
            if (historySPA.length > 1) {
                // Remove a página atual
                historySPA.pop();
                // Página anterior
                const ultimaPagina = historySPA[historySPA.length - 1];
                sessionStorage.setItem("historySPA", JSON.stringify(historySPA));

                // Se NÃO for pesquisa, limpa a pesquisa salva
                if (!ultimaPagina.includes("pesquisa.php")) {
                    sessionStorage.removeItem('ultimaPesquisa');
                }

                // Esconde a navbar
                const navbar = document.getElementById("navbar");
                if (navbar) navbar.classList.remove("navbar-esconde");

                // Carrega via fetch
                carregarPagina(ultimaPagina, () => {
                    // Chama init adequado dependendo da página
                    if (ultimaPagina.includes("pesquisa.php") && typeof initPesquisa === "function") {
                        setTimeout(() => {
                            initPesquisa();
                        }, 100);
                    }
                    if (ultimaPagina.includes("assistir.php") && typeof initAssistir === "function") {
                        initAssistir();
                    }
                    if (ultimaPagina.includes("perfil.php") && typeof initPerfil === "function") {
                        initPerfil();
                    }
                });
            } else {
                // Se não tiver histórico, volta para inicio
                carregarPagina("paginas/inicio.php");
            }
        }

        carregarPagina("paginas/inicio.php");

        navItems.on("click", function() {
            const id = $(this).attr("id");

            // Remove o ativo atual
            navItems.removeClass("ni-ativo");

            // Adiciona o ativo ao clicado
            $(this).addClass("ni-ativo");

            // Se NÃO for pesquisa, limpa a pesquisa salva
            if (id !== "navbar-pesquisa") {
                sessionStorage.removeItem('ultimaPesquisa');
            }

            // Decide qual página carregar
            switch (id) {
                case "navbar-inicio":
                    carregarPagina("paginas/inicio.php");
                    break;
                case "navbar-pesquisa":
                    carregarPagina("paginas/pesquisa.php", function() {
                        if (typeof initPesquisa === "function") initPesquisa();
                    });
                    break;
                case "navbar-jogo":
                    carregarPagina("paginas/jogos.php");
                    break;
                case "navbar-perfil":
                    carregarPagina("paginas/perfil.php", function() {
                        if (typeof initPerfil === "function") initPerfil();
                    });
                    break;
            }
        });
    });
</script>
<script src="components/funcoes.js"></script>