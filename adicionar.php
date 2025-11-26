<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Livro</title>
    <link id="theme-link" rel="stylesheet" href="css/style-claro.css">
    <script src="js/tema.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="livros.php">Meus Livros</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="equipe.php">Equipe</a></li>
            </ul>
        </nav>
        <button id="theme-toggle">Alternar Tema</button>
    </header>

    <main>
        <section>
            <h2>Novo Livro</h2>
            <form action="adicionar.php" method="POST">
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Autor:</label>
                    <input type="text" name="autor" required>
                </div>
                <div class="form-group">
                    <label>Ano:</label>
                    <input type="number" name="ano" required>
                </div>
                <div class="form-group">
                    <label>Gênero:</label>
                    <input type="text" name="genero" required>
                </div>
                <div class="form-group">
                    <label>Caminho da Imagem (ex: img/foto.jpg ou URL):</label>
                    <input type="text" name="capa" value="img/padrao.jpg" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="enviar">Cadastrar</button>
                </div>
            </form>
        </section>
    </main>

    <?php
    // (Req 3.b) Processar o formulário
    if (isset($_POST['enviar'])) {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $ano = $_POST['ano'];
        $genero = $_POST['genero'];
        $capa = $_POST['capa'];

        $sql = "INSERT INTO livros (titulo, autor, ano, genero, capa) VALUES ('$titulo', '$autor', '$ano', '$genero', '$capa')";

        if ($conn->query($sql) === TRUE) {
            // (Req 3.b.ii) Mensagem de sucesso e redirecionamento
            echo "<script>
                alert('Livro cadastrado com sucesso!');
                window.location.href = 'livros.php';
            </script>";
        } else {
            echo "<script>alert('Erro ao cadastrar: " . $conn->error . "');</script>";
        }
    }
    ?>
    
    <footer><p>&copy; 2025</p></footer>
</body>
</html>