<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'escudo'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/shield 100 un.jpg" class="card-img-top produto-img" alt="Escudo de carta central com 100 unidades">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Escudo de carta central com 100 unidades </h5>
        <p class="preco"> R$ 12,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Escudo de carta central com 100 unidades"
          data-preco="R$ 12,00" data-imagem="imagens/shield 100 un.jpg"
          data-descricao="Escudo de carta central com 100 unidades."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/shield 60 un.jpg" class="card-img-top produto-img" alt="Escudo de carta ultimatePRO com 60 unidades">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> Escudo de carta ultimatePRO com 60 unidades </h5>
        <p class="preco"> R$ 8,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="Escudo de carta ultimatePRO com 60 unidades"
          data-preco="R$ 8,00" data-imagem="imagens/shield 60 un.jpg"
          data-descricao="Escudo de carta ultimatePRO com 60 unidades."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>