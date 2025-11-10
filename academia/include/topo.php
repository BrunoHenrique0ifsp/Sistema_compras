<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/topo.css">
</head>
<body>
    <div class="principal">
        <div class="plano"><a href="plano.php"><img src="img/Plano.png" alt=""></a></div>

        <div class="caixa-pesquisa">
            <form action="sql/pesquisa.php" method="get">
                <input type="text" placeholder="Pesquisar...">
                <button type="submit"><img src="img/lupa.png" alt="Pesquisar"></button>
            </form>
        </div>

        <div class="direita">
            <?php if(isset($_SESSION['idUsuario'])): ?>
                <!-- Usuário logado -->
                <div class="login"><a href="perfil.php"><img src="img/Login.png" alt="Perfil"></a>
                <a href="perfil.php"><p><?php echo $_SESSION['nome']; ?></p></a></div>
            <?php else: ?>
                <!-- Usuário NÃO logado -->
                <div class="login"><a href="login.html"><img src="img/Login.png" alt="Logar"></a>
                <a href="login.html"><p>Logar</p></a></div>
            <?php endif; ?>

            <div class="carrinho"><a href="carrinho.php"><img src="img/Compra.png" alt="Compra"></a>
            <a href="carrinho.php"><p>carrinho</p></a></div>
        </div>
    </div>
</body>
</html>
