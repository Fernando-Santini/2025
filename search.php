<?php
include 'connect.php';

$busca = $_GET['busca'] ?? '';
$campo = $_GET['campo'] ?? 'livre';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1 ";
if (!empty($busca)) {
    $busca = $conn->real_escape_string($busca);
    if ($campo === 'titulo') {
        $where .= "AND titulo LIKE '%$busca%'";
    } elseif ($campo === 'autor') {
        $where .= "AND autor LIKE '%$busca%'";
    } elseif ($campo === 'isbn') {
        $where .= "AND isbn LIKE '%$busca%'";
    } else {
        $where .= "AND (titulo LIKE '%$busca%' OR autor LIKE '%$busca%' OR isbn LIKE '%$busca%')";
    }
}

$sql_count = "SELECT COUNT(*) AS total FROM Livros $where";
$total_result = $conn->query($sql_count)->fetch_assoc();
$total_livros = $total_result['total'];
$total_paginas = ceil($total_livros / $limit);

$sql = "SELECT * FROM Livros $where LIMIT $limit OFFSET $offset";
$resultado = $conn->query($sql);
?>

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
                <a href="search.php" class="btn btn-dark" id="but-init">
                    PESQUISA >
                </a>
            </div>
        </div>
        <h2>Resultado da busca</h2>
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($livro = $resultado->fetch_assoc()): ?>
                <div class="card mb-3 bg-dark text-light border border-light">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($livro['titulo']) ?></h5>
                        <p class="card-text"><strong>Autor:</strong> <?= htmlspecialchars($livro['autor']) ?></p>
                        <p class="card-text"><strong>Editora:</strong> <?= htmlspecialchars($livro['editora']) ?></p>
                        <p class="card-text"><strong>Ano:</strong> <?= $livro['ano_publicacao'] ?></p>
                        <p class="card-text"><strong>ISBN:</strong> <?= $livro['isbn'] ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="not-found">Nenhum livro encontrado para sua busca.</div>
        <?php endif; ?>

        <?php if ($total_paginas > 1): ?>
            <nav aria-label="Navegação de página">
                <ul class="pagination justify-content-center mt-4 bg-dark text-light">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?busca=<?= urlencode($busca) ?>&campo=<?= $campo ?>&page=<?= $page - 1 ?>">Anterior</a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?busca=<?= urlencode($busca) ?>&campo=<?= $campo ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="?busca=<?= urlencode($busca) ?>&campo=<?= $campo ?>&page=<?= $page + 1 ?>">Próxima</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
    <div class="row">
        <div class="col-md-12 barra-endereco">
            <a href="index.php" class="btn btn-dark" id="but-init">
                PÁGINA INICIAL >
            </a>
            <a href="search.php" class="btn btn-dark" id="but-init">
                PESQUISA >
            </a>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>