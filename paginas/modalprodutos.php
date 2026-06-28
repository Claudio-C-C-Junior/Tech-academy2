<div class="modal fade" id="modalProduto" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalNome"> Produto </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <img id="modalImagem" src="" class="img-fluid produto-modal-img">
                    </div>
                    <div class="col-md-6">
                        <h3 id="modalTitulo"></h3>
                        <p id="modalDescricao"></p>
                        <h2 class="preco" id="modalPreco"></h2>
                        <label class="form-label mt-3"> Quantidade </label>
                        <div class="d-flex align-items-center mb-4">
                        <button class="btn btn-outline-secondary" id="menos"> − </button>
                        <input id="quantidade" class="form-control text-center mx-2" value="1" readonly> 
                        <button class="btn btn-outline-secondary" id="mais"> + </button>
                    </div>
                    <button id="adicionarCarrinho" class="btn btn-success w-100"> Adicionar ao Carrinho </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>