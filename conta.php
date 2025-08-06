<?php
session_start();
include("connect.php");

if (isset($_SESSION['usuario'])) {
    $user = $_SESSION['usuario'];

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_conta'])) {
        $nome = $_POST['nome'];
        $telefone = $_POST['telefone'];
        $endereco = $_POST['endereco'];
        $email = $_POST['email'];
        $id = $user['id_usuario'];

        $sql = "UPDATE Usuarios SET nome=?, telefone=?, endereco=?, email=? WHERE id_usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $telefone, $endereco, $email, $id);

        if ($stmt->execute()) {
            $_SESSION['usuario'] = array_merge($user, [
                'nome' => $nome,
                'telefone' => $telefone,
                'endereco' => $endereco,
                'email' => $email
            ]);
            header("Location: conta.php?sucesso=1");
            exit;
        } else {
            $erro = "Erro ao atualizar os dados.";
        }
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email_login'];

    $sql = "SELECT * FROM Usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $_SESSION['usuario'] = $user;
        header("Location: conta.php");
    } else {
        $erro = "Email não encontrado.";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['criar_conta'])) {
    $nome = $_POST['nome_novo'];
    $email = $_POST['email_novo'];
    $telefone = $_POST['telefone_novo'];
    $endereco = $_POST['endereco_novo'];

    $sql = "INSERT INTO Usuarios (nome, email, telefone, endereco) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nome, $email, $telefone, $endereco);

    if ($stmt->execute()) {
        $novo_id = $stmt->insert_id;
        $result = $conn->query("SELECT * FROM Usuarios WHERE id_usuario = $novo_id");
        $_SESSION['usuario'] = $result->fetch_assoc();
        header("Location: conta.php?nova=1");
        exit;
    } else {
        $erro_criacao = "Erro ao criar conta. E-mail pode já estar em uso.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="JS/bootstrap.bundle.min.js"></script>
</head>

<body class="body">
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
                <a href="conta.php" class="btn btn-dark" id="but-init">
                    MINHA CONTA >
                </a>
            </div>
        </div>
        <div class="input_conta">
            <h1>Minha Conta</h1>
            <?php if (isset($_SESSION['usuario'])): ?>
                <form method="POST" action="conta.php">
                    <input type="hidden" name="editar_conta" value="1">
                    <label>ID:</label><br>
                    <input type="text" value="<?= $user['id_usuario'] ?>" disabled><br><br>

                    <label>Nome:</label><br>
                    <input type="text" name="nome" value="<?= $user['nome'] ?>"><br><br>

                    <label>Email:</label><br>
                    <input type="email" name="email" value="<?= $user['email'] ?>"><br><br>

                    <label>Telefone:</label><br>
                    <input type="text" name="telefone" value="<?= $user['telefone'] ?>"><br><br>

                    <label>Endereço:</label><br>
                    <input type="text" name="endereco" value="<?= $user['endereco'] ?>"><br><br>

                    <label>Data de Cadastro:</label><br>
                    <input type="text" value="<?= $user['data_cadastro'] ?>" disabled><br><br>

                    <button type="submit" id="mi-cuenta" class="btn btn-dark">Salvar Alterações</button>
                </form>
                <br>
                <a href="logout.php">Sair da Conta</a>

                <?php if (isset($_GET['sucesso']))
                    echo "<p>Dados atualizados com sucesso.</p>"; ?>
                <?php if (isset($_GET['nova']))
                    echo "<p>Conta criada e logado com sucesso.</p>"; ?>
                <?php if (isset($erro))
                    echo "<p>$erro</p>"; ?>

            <?php else: ?>
                <form method="POST" action="conta.php">
                    <input type="hidden" name="login" value="1">
                    <h2>Entrar</h2>
                    <label>Email:</label><br>
                    <input type="email" name="email_login" required><br><br>
                    <a type="submit" class="btn btn-dark" id="mi-cuenta" href="conta.php">ENTRAR</a>
                    <?php if (isset($erro))
                        echo "<p>$erro</p>"; ?>
                </form>
                <form method="POST" action="conta.php">
                    <input type="hidden" name="criar_conta" value="1">
                    <h2>Criar Nova Conta</h2>
                    <label>Nome:</label><br>
                    <input type="text" name="nome_novo" required><br><br>

                    <label>Email:</label><br>
                    <input type="email" name="email_novo" required><br><br>

                    <label>Telefone:</label><br>
                    <input type="text" name="telefone_novo"><br><br>

                    <label>Endereço:</label><br>
                    <input type="text" name="endereco_novo"><br><br>

                    <a type="submit" class="btn btn-dark" id="mi-cuenta" href="conta.php">CRIAR CONTA</a>
                    <?php if (isset($erro_criacao))
                        echo "<p>$erro_criacao</p>"; ?>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 barra-endereco">
                <a href="index.php" class="btn btn-dark" id="but-init">
                    PÁGINA INICIAL >
                </a>
                <a href="conta.php" class="btn btn-dark" id="but-init">
                    MINHA CONTA >
                </a>
            </div>
        </div>
    </div>
</body>

</html>