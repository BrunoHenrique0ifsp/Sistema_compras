<?php
session_start();
include '../sql/conexao.php';

if(!isset($_SESSION['idUsuario'])){
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['idUsuario'];
$idPlano = $_POST['idPlano'];
$pagamento = $_POST['pagamento'];

$sqlCliente = "SELECT * FROM Cliente WHERE idUsuario = '$idUsuario'";
$result = $conexao->query($sqlCliente);

if($result->num_rows == 1){
    $cliente = $result->fetch_assoc();
    $cpf = $cliente['cpf'];
    $sqlUpdate = "UPDATE Cliente SET IdPlano = '$idPlano' WHERE idUsuario = '$idUsuario'";
    $conexao->query($sqlUpdate);
} else {
    $cpf = '00000000000';
    $sqlInsert = "INSERT INTO Cliente (cpf, cartao, IdPlano, idUsuario) VALUES ('$cpf', '$pagamento', '$idPlano', '$idUsuario')";
    $conexao->query($sqlInsert);
}

$sqlPlano = "SELECT * FROM Plano WHERE idPlano = '$idPlano'";
$resPlano = $conexao->query($sqlPlano);
$plano = $resPlano->fetch_assoc();

$valor = number_format($plano['valorPlano'], 2, ',', '.');
$valorFloat = $plano['valorPlano'];
$nomePlano = $plano['codigoPlano'];
$nomeUsuario = $_SESSION['nome'];
$dataHora = date('d/m/Y \à\s H:i:s');
$cpfMascarado = substr($cpf, 0, 3) . '.***.' . substr($cpf, 6, 3) . '-**';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Pagamento Concluído</title>
<link rel="stylesheet" href="../css/comprovante.css">
</head>
<body>
<div class="comprovante">
    <div class="icone">
        <div class="circulo">
            <div class="check"></div>
        </div>
    </div>
    <h2>Pagamento <?php echo ucfirst($pagamento); ?> realizado com sucesso!</h2>
    <p class="data"><?php echo $dataHora; ?></p>
    <hr>
    <p class="valor-texto">Valor do pagamento</p>
    <p class="valor">R$ <?php echo $valor; ?></p>
    <p class="para">Para</p>
    <p class="nome"><?php echo $nomeUsuario; ?></p>
    <p class="cpf">CPF: <?php echo $cpfMascarado; ?></p>
    <a href="../index.php" class="botao">Voltar ao início</a>
</div>
</body>
</html>
