<?php require 'header.php' ?>

<main>
    <h1>Produtos cadastrados</h1>

    <?php if($resultado->num_rows === 0): ?>
        <div>
            <p>Nenhum produto encontrado</p>
            <a href="cadastrar_produto.php">Cadastrar</a>
        </div>
    <?php else: ?>
        <div>
            <?php while ($produto = $resultado->fetch_assoc()): ?>
                <div>
                     <div>
                         <?php if (!empty($produto['imagem']) && file_exists('uploads/' . $produto['imagem'])): ?>
                             <img src="uploads/<?= htmlspecialchars($produto['imagem']): ?>" 
                             alt="<?= htmlspecialchars($produto['nome'])  ?>"> 
                            <?php else: ?> 
                                <div>
                                    <p> PRODUTO SEM IMAGEM </p>
                                </div>
                                <?php endif,>
                     </div>
                        
                </div>   
        </div>
</main>

<?php require 'footer.php' ?>
