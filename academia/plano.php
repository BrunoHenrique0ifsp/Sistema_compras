<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos</title>
    <link rel="stylesheet" href="css/plano.css">
</head>
<body>
    <?php 
        include 'include/topo.php';
        require_once './sql/conexao.php';

        if ($conexao->connect_error) {
            die("Erro ao conectar: " . $conexao->connect_error);
        }

        $sql = "SELECT * FROM Plano";
        $result = $conexao->query($sql);
    ?>



    <div class="prinPlano">

            <?php while($plano = $result->fetch_assoc()) { ?>
                <div class="plano-card">
    <h2><?php echo "Plano " . $plano['codigoPlano']; ?></h2>
    <p><?php echo $plano['descricao']; ?></p>
    <div class="valor">R$<?php echo number_format($plano['valorPlano'], 2, ',', '.'); ?></div>
     <?php if(isset($_SESSION['idUsuario'])): ?>
    <a href="compra.php?idPlano=<?php echo $plano['idPlano']; ?>"><button>Comprar</button></a>
    <?php else: ?>
        <a href="login.html"><button>Comprar</button></a>
        <?php endif; ?>
</div>
            <?php } ?>
    </div>

    <?php 
    include 'include/rodape.php'
    
    ?>

</body>
</html>