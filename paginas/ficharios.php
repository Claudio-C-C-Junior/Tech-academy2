<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'fichario'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/fichario cinza.jpg" class="card-img-top produto-img" alt="fichario cinza">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Fichario cinza </h5>
        <p class="preco"> R$ 49,90 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="fichario cinza"
          data-preco="R$ 49,90" data-imagem="imagens/fichario cinza.jpg"
          data-descricao="fichario cinza."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/fichario marrom.jpg" class="card-img-top produto-img" alt="fichario marrom">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Fichario marrom </h5>
        <p class="preco"> R$ 49,90 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="fichario marrom"
          data-preco="R$ 49,90" data-imagem="imagens/fichario marrom.jpg"
          data-descricao="fichario marrom."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/fichario charizard.jpg" class="card-img-top produto-img" alt="fichario do charizard">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> fichario do charizard </h5>
        <p class="preco"> R$ 60,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="fichario charizard"
          data-preco="R$ 60,00" data-imagem="imagens/fichario charizard.jpg"
          data-descricao="fichario do charizard."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>