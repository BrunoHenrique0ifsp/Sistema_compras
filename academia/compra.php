<?php
include 'sql/conexao.php'; // sua conexão MySQL

// Recebe o idPlano via GET
$idPlano = isset($_GET['idPlano']) ? intval($_GET['idPlano']) : 0;

// Busca no banco
$sql = "SELECT valorPlano FROM Plano WHERE idPlano = $idPlano";
$result = $conexao->query($sql);
$valorPlano = ($result->num_rows > 0) ? $result->fetch_assoc()['valorPlano'] : "0.00";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/compra.css">
    <title>Comprar Plano</title>
</head>
<body>

<div class="overlay">
    <form class="card" action="core/processa_compra.php" method="POST">
        <input type="hidden" name="idPlano" value="<?php echo $idPlano; ?>">

        <input type="text" name="valor" value="R$ <?php echo number_format($valorPlano, 2, ',', '.'); ?>" readonly>

        <select name="pagamento" required>
            <option value="">Escolha</option>
            <option value="debito">Cartão de débito</option>
            <option value="credito">Cartão de crédito</option>
            <option value="pix">Pix</option>
        </select>

        <button type="submit" class="confirmar">CONFIRMAR</button>
        <a href="index.php" class="cancelar">CANCELAR</a>
    </form>
</div>

</body>
</html>
