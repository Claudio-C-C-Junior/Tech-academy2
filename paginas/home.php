<?php
include 'paginas/conexao.php';
include 'paginas/funcoes.php';
$sql = "SELECT * FROM produtos WHERE id_categoria = 1";
$resultado = $conexao->query($sql);
$resultado = buscarProdutosPorCategoria($conexao, 1);
?>
<div class="container">
    <img src="imagens/poster.jpg" class="poster img-fluid" alt="Poster">
    <h2 class="text-center my-5">Produtos em Destaque</h2>
    <div class="row g-4">
        <?php while($produto = $resultado->fetch_assoc()): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card produto-card h-100">
                <img
                    src="<?= $produto['imagem']; ?>"
                    class="card-img-top produto-img"
                    alt="<?= $produto['nome']; ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">
                        <?= $produto['nome']; ?>
                    </h5>
                    <p class="preco">
                        <?= formatarPreco($produto['preco']); ?>
                    </p>
                    <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
                    data-bs-target="#modalProduto" data-nome="<?= $produto['nome']; ?>"
                    data-preco="<?= formatarPreco($produto['preco']); ?>" data-imagem="<?= $produto['imagem']; ?>"
                    data-descricao="<?= $produto['descricao']; ?>"> Ver Produto </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'modalProdutos.php'; ?>