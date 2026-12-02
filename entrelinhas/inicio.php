
<?php
require_once "conexao.php";

$busca = $_GET['pesquisa'] ?? '';

$sql = "SELECT * FROM livros
        WHERE titulo LIKE :busca
        OR autor LIKE :busca
        ORDER BY id";

$consulta = $conexao->prepare($sql);

$consulta->execute([
    ':busca' => "%$busca%"
]);

$livros = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Literária</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Biblioteca Literária</h1>
    <p>Explore histórias, descubra mundos.</p>
</header>

<section>
    <h2>Nosso Catálogo</h2>
    <p>Encontre sua próxima leitura favorita.</p>

    <form method="GET">
        <input
            type="text"
            name="pesquisa"
            placeholder="Pesquisar por título ou autor..."
            value="<?= htmlspecialchars($busca) ?>"
        >
        <button type="submit">Pesquisar</button>
    </form>

    <div class="catalogo">

        <?php foreach ($livros as $livro): ?>

            <div class="livro">

                <img
                    src="<?= htmlspecialchars($livro['capa']) ?>"
                    alt="Capa do livro"
                >

                <h3>
                    <?= htmlspecialchars($livro['titulo']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($livro['autor']) ?>
                </p>

                <span>
                    <?= htmlspecialchars($livro['categoria']) ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>
</section>

</body>
</html>
