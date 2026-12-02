
<?php

$host = "localhost";
$banco = "biblioteca";
$usuario = "root";
$senha = ""; // Coloque sua senha do MySQL, se houver

try {
    $conexao = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $erro) {
    die("Erro na conexão: " . $erro->getMessage());
}

?>
