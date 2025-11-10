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
    <link rel="stylesheet" href="css/produto.css">
</head>
<body>

<div class="Tudo">
    <?php
    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            $imagem = base64_encode($linha['imagem']);
            echo "<a href='ver_produto.php?idProduto={$linha['idProduto']}' class='card'>";
            echo "<h3>{$linha['nome']}</h3>";
            echo "<img src='data:image/jpeg;base64,{$imagem}' alt='Produto'>";
            echo "<p><strong>R$" . number_format($linha['valor'], 2, ',', '.') . "</strong></p>";
            echo "</a>";
        }
    } else {
        echo "<p>Nenhum produto encontrado.</p>";
    }
    ?>
</div>

</body>
</html>
