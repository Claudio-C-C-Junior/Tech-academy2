<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'caixa-deck'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/caixa deck azul.jpg" class="card-img-top produto-img" alt="caixa de deck azul">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Caixa de deck azul </h5>
        <p class="preco"> R$ 29,90 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Caixa de deck azul"
          data-preco="R$ 29,90" data-imagem="imagens/caixa deck azul.jpg"
          data-descricao="caixa de deck azul."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/caixa deck preta.jpg" class="card-img-top produto-img" alt="Caixa de deck preta">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Caixa de deck preta </h5>
        <p class="preco"> R$ 29,90 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Caixa de deck preta"
          data-preco="R$ 29,90" data-imagem="imagens/caixa deck preta.jpg"
          data-descricao="Caixa de deck preta."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/caixa deck pokebola.jpg" class="card-img-top produto-img" alt="caixa de deck pokebola">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Caixa de deck pokebola </h5>
        <p class="preco"> R$ 32,50 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="caixa de deck pokebola"
          data-preco="R$ 32,50" data-imagem="imagens/caixa deck pokebola.jpg"
          data-descricao="caixa de deck pokebola."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>