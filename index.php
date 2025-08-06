<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Apparício Silva Rilo</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="JS/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-dark">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 topo text-light">
                <div class="img-topo">
                    <img src="img/iffar-logo.png" class="logo-iffar-topo">
                </div>
                <div class="text-topo">
                    <p id="nome-biblioteca"> BIBLIOTECA VIRTUAL <br>APPARÍCIO SILVA RILLO</p>
                </div>
                <!-- a partir desse ponto desisti de tudo, ai comcei a colocar nomes absurdos pras divs já tinha ingles e portugues misturado, então decidi adicionar espanhol e alemão, pois eu posso e não há ninguem ou nada que não me deixe fazer isso -->
                <div class="buttons">
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <a class="btn btn-dark" id="mi-cuenta" href="conta.php">
                            Minha Conta
                        </a>
                        <a class="btn btn-dark" id="hablar-con" href="contato.php">
                            Fale com a Bibliotecária
                        </a>
                    </div>
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <a class="btn btn-dark" id="Bibliotheksnutzung">
                            Uso da Biblioteca
                        </a>
                        <a class="btn btn-dark" id="Studienunterstutzung">
                            Apoio ao Estudo
                        </a>
                        <a class="btn btn-dark" id="Raume">
                            Espaços
                        </a>
                        <a class="btn btn-dark" id="An">
                            Sobre
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 barra-endereco">
                <a href="index.php" class="btn btn-dark" id="but-init">
                    PÁGINA INICIAL >
                </a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 painel-foto">
            <div class="texto-foto d-flex align-items-end align-middle">
                <p>
                    Conheça nossos<br>locais para estudo
                </p>
            </div>
        </div>
        <div class="col-md-6 painel-busca">
            <form action="search.php" method="GET" class="mb-4">
                <div class="bg-warning-subtle p-4 rounded">
                    <div class="mb-3 d-flex flex-wrap gap-2 ">
                        <button type="submit" name="tipo" value="geral" class="btn btn-outline-dark">Pesquisa
                            geral</button>
                        <button type="submit" name="tipo" value="ebooks" class="btn btn-outline-dark">E-books</button>
                        <a href="pesquisa_avancada.php" class="btn btn-outline-dark">Pesquisa Avançada</a>
                        <a href="#" class="btn btn-outline-dark">Acessibilidade</a>
                    </div>
                    <div class="input-group">
                        <input type="text" class="form-control" name="busca" placeholder="Digite sua busca aqui"
                            required>
                        <select name="campo" class="form-select" style="max-width: 150px;">
                            <option value="livre" selected>Termo livre</option>
                            <option value="titulo">Título</option>
                            <option value="autor">Autor</option>
                            <option value="isbn">ISBN</option>
                        </select>
                        <button class="btn btn-danger" type="reset">X</button>
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 painel-duvidas">
        </div>
        <div class="col-md-6 painel-horarios">

        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 barra-endereco">
                <a href="index.php" class="btn btn-dark" id="but-init">
                    PÁGINA INICIAL >
                </a>
            </div>
        </div>
    </div>
</body>