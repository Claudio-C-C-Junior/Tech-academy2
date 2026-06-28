<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'action-figure'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/funko charizard.jpg" class="card-img-top produto-img" alt="Funko pop charizard">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Funko pop charizard </h5>
        <p class="preco"> R$ 120,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Funko pop charizard"
          data-preco="R$ 120,00" data-imagem="imagens/funko charizard.jpg"
          data-descricao="Funko pop charizard."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/funko lucario.jpg" class="card-img-top produto-img" alt="Funko pop lucario">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Funko pop lucario </h5>
        <p class="preco"> R$ 120,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Funko pop lucario"
          data-preco="R$ 120,00" data-imagem="imagens/funko lucario.jpg"
          data-descricao="Funko pop lucario."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/funko pikachu.jpg" class="card-img-top produto-img" alt="Funko pop pikachu">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Funko pop pikachu </h5>
        <p class="preco"> R$ 120,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Funko pop pikachu"
          data-preco="R$ 120,00" data-imagem="imagens/funko pikachu.jpg"
          data-descricao="Funko pop pikachu."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>