<?php
$sql = "SELECT * FROM produtos WHERE tipo = 'pelucia'";
?>
<div class="row g-4">
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/charizard pelucia.jpg" class="card-img-top produto-img" alt="pelucia de charizard">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> pelucia de charizard </h5>
        <p class="preco"> R$ 85,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="pelucia de charizard"
          data-preco="R$ 85,00" data-imagem="imagens/charizard pelucia.jpg"
          data-descricao="pelucia de charizard."> Ver Produto </button>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="card produto-card h-100">
      <img src="imagens/pelucia pikachu dormindo.jpg" class="card-img-top produto-img" alt="pelucia de pikachu dormindo">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"> pelucia de pikachu dormindo </h5>
        <p class="preco"> R$ 85,00 </p>
        <button class="btn btn-primary mt-auto ver-produto" data-bs-toggle="modal"
          data-bs-target="#modalProduto" data-nome="pelucia de pikachu dormindo"
          data-preco="R$ 85,00" data-imagem="imagens/pelucia pikachu dormindo.jpg"
          data-descricao="pelucia de pikachu dormindo."> Ver Produto </button>
      </div>
    </div>
  </div>
</div>
<?php include 'modalprodutos.php'; ?>