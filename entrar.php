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

        <div class="nav-icons">
            <a href="header.php" class="icon">🔍</a>
            <a href="entrar.php" class="icon">👤</a>
            <a href="" class="icon">🛒</a>
            <a href="" class="icon menu-hamburger">☰</a>
        </div>
    </main> 

    <div class="login-container">
    <form class="login-card">
        <h2>Entrar</h2>
        
        <div class="input-group">
            <label for="email">E-mail*</label>
            <input type="email" id="email" required>
        </div>
        
        <div class="input-group">
            <label for="password">Senha*</label>
            <input type="password" id="password" required>
        </div>
        
        <button type="submit" class="btn-entrar">Entrar</button>
        
        <p class="cadastro-link">
            Não possui uma conta? <a href="#">Cadastrar.</a>
        </p>
    </form>
</div>