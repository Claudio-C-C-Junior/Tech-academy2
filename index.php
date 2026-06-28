<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Templo TCG</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="imagens/templo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-principal">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="imagens/templo.png" alt="Templo TCG">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="home">Pagina inicial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sobre">Quem somos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contato">Contato</a>
                    </li>
                </ul>
                <form class="d-flex mx-auto" role="search" style="width: 350px;">
                    <input class="form-control me-2" type="search" placeholder="Faça sua busca" aria-label="search" />
                    <button class="btn btn-outline-secondary" type="submit">
                        <img src="imagens/pesquisa.png" alt="pesquisa">
                    </button>
                </form>
                <div class="d-flex align-items-center">
                    <a href="carrinho" class="nav-link me-3">
                        <i class="bi bi-cart3"></i> Carrinho
                    <span id="contadorCarrinho" class="badge bg-danger"> 0 </span>
                    </a>
                    <a href="login" class="btn btn-outline-secondary">
                        <i class="bi bi-person-circle" href="login"></i> Faça seu login ou cadastre-se
                    </a>

                </div>
            </div>
        </div>
    </nav>
<nav class="navbar navbar-expand-lg menu-categorias">
    <div class="container">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item dropdown px-3">
                <a class="nav-link dropdown-toggle menu-link"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown">Boosters
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="pokemon-caos">Caos Ascendente</a></li>
                    <li><a class="dropdown-item" href="pokemon-equilibrio">Equilíbrio Perfeito</a></li>
                    <li><a class="dropdown-item" href="pokemon-fogo">Fogo Fantasmagórico</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="boosters">Todas as edições</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown px-3">
                <a class="nav-link dropdown-toggle menu-link"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown">Acessórios
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="caixas-de-deck">Caixas de Deck</a></li>
                    <li><a class="dropdown-item" href="ficharios">Fichários</a></li>
                    <li><a class="dropdown-item" href="escudos-de-carta">Escudos de Carta</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown px-3">
                <a class="nav-link dropdown-toggle menu-link"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown">Colecionáveis
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="pelucias">Pelúcias</a></li>
                    <li><a class="dropdown-item" href="action-figures">Action Figures</a></li>
                    <li><a class="dropdown-item" href="funko-pop">Funko Pop</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
    <main>
        <?php
        if (isset($_GET["param"])) {
            $p = explode("/", $_GET["param"]);
        }

        $page = $p[0] ?? "home";

        $pagina = "paginas/{$page}.php";

        if (file_exists($pagina)) {
            include $pagina;
        } else {
            include "paginas/erro.php";
        }
        ?>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4">
                    <p>
                        <a href="index.php" title="Templo TCG">
                            <img src="imagens/templo.png" alt="Templo TCG">
                        </a>
                    </p>
                </div>
                <div class="col-12 col-md-4">
                    <p>
                        <strong>Menu:</strong>
                    </p>
                    <p>
                    </p>
                    <ul>
                        <li>
                            <a href="home" class="link">Página inicial</a>
                        </li>
                        <li>
                            <a href="sobre" class="link">Quem Somos</a>
                        </li>
                        <li>
                            <a href="contato" class="link">Contato</a>
                        </li>
                    </ul>
                    <p></p>
                </div>
                <div class="col-12 col-md-4">
                    <p>
                        <strong>Endereço:</strong>
                    </p>
                    <p>
                        <i class="fas fa-map-marker-alt"></i> Av. Irmãos Pereira 670, Campo Mourão - PR
                    </p>
                    <p>
                        <strong>Contatos:</strong>
                    </p>
                    <p>
                        <i class="fas fa-envelope"></i> contato@TemploTCG.com.br<br>
                        <i class="fas fa-phone"></i> (011) 1406
                    </p>
                </div>
            </div>
            <hr>
            <p class="text-center">Desenvolvido por Claudio Cezar Coelho Junior</p>
        </div>
    </footer>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/modal.js"></script>
    <script src="js/home.js"></script>
    <script src="js/carrinho.js"></script>
    <script src="js/contador.js"></script>
</body>

</html>