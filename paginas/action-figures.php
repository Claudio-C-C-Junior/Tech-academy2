<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'action-figure'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/action figure blastoise.jpg" class="card-img-top produto-img" alt="action figure blastoise">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Action figure blastoise </h5>
        <p class="preco"> R$ 100,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="action figure blastoise"
          data-preco="R$ 100,00" data-imagem="imagens/action figure blastoise.jpg"
          data-descricao="Boneco action figure blastoise."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/action figure venusaur.png" class="card-img-top produto-img" alt="action figure venusaur">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Action figure venusaur </h5>
        <p class="preco"> R$ 100,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="action figure venusaur"
          data-preco="R$ 100,00" data-imagem="imagens/action figure venusaur.png"
          data-descricao="Boneco action figure venusaur."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/action figure charizard.png" class="card-img-top produto-img" alt="action figure charizard">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Action figure charizard </h5>
        <p class="preco"> R$ 100,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="action figure charizard"
          data-preco="R$ 100,00" data-imagem="imagens/action figure charizard.png"
          data-descricao="Boneco action figure charizard."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>