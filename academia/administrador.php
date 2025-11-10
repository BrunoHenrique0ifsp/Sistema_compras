<?php
require_once 'sql/conexao.php';

$sql = "SELECT * FROM Produto";
$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="css/administrador.css">
</head>
<body>
    <?php include 'include/topo.php'; ?>
<div class="container">
    <div class="produtos-box">
        <div class="topo">SELECIONAR PRODUTO</div>
        <div class="grid-produtos">
            <?php
            if ($resultado->num_rows > 0) {
                while ($linha = $resultado->fetch_assoc()) {
                    $imagem = base64_encode($linha['imagem']);
                    echo "<div class='produto'>";
                    echo "<img src='data:image/jpeg;base64,{$imagem}' alt='Imagem do Produto'>";
                    echo "<p>{$linha['nome']}</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>Nenhum produto encontrado.</p>";
            }
            ?>
        </div>
    </div>
    <div class="botoes">
        <a href="administrador/adicionar_produto.php" class="btn">ADICIONAR PRODUTO</a>
        <a href="" class="btn">ALTERRAR PRODUTO</a>
    </div>
</div>
</body>
</html>
