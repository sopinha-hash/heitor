<?php 
    require_once 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dórion - Loja de Esportes</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

    <main class="navbar">       
        <div class="logo-topo">
            <a href="index.php"><img class="img-logo-topo" src="imagem/boneco.png" alt="Logo Dórion"></a>
        </div>

        <nav class="nav-links">
            <a href="ofertas.php">Ofertas</a>
            <a href="ofertas.php">Lançamentos</a>
            <a href="#">Masculino</a>
            <a href="#">Feminino</a>
        </nav>

        <div class="nav-icons">
            <span class="icon">🔍</span>
            <span class="icon">🛒</span>
            <span class="icon menu-hamburger">☰</span>
        </div>
    </main> 

    <section class="hero-banner">
        <img class="img-vini-ronaldinho" src="imagem/vinironaldinho.avif" alt="Banner Dórion">
        
        <div class="elementos-sobrepostos">
            <img class="boneco-branco" src="imagem/bonecob.png" alt="Ícone Branco">
            <div class="brand-logo-white">
                <h1>Dórion</h1>
            </div>
        </div>
    </section>

</body>
</html>