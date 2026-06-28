let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
function salvarCarrinho() {
    localStorage.setItem("carrinho", JSON.stringify(carrinho));
    atualizarContador();
}
function mostrarCarrinho() {
    const lista = document.getElementById("listaCarrinho");
    const totalTexto = document.getElementById("totalCarrinho");
    if (!lista) return;
    if (carrinho.length === 0) {
        lista.innerHTML = `
            <div class="alert alert-warning text-center">
                <h4>Seu carrinho está vazio.</h4>
                <p>Adicione alguns produtos para começar suas compras.</p>
                <a href="home" class="btn btn-primary">
                    Continuar Comprando
                </a>
            </div>
        `;
        totalTexto.innerHTML = "";
        return;
    }
    let html = "";
    let total = 0;
    carrinho.forEach((produto, index) => {
        let preco = Number(
            produto.preco
                .replace("R$", "")
                .replace(",", ".")
        );
        let subtotal = preco * produto.quantidade;
        total += subtotal;
        html += `
        <div class="card mb-4 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 text-center">
                    <img
                        src="${produto.imagem}"
                        class="img-fluid p-3"
                        style="max-height:180px; object-fit:contain;">
                </div>
                <div class="col-md-9">
                    <div class="card-body">
                        <h4>${produto.nome}</h4>
                        <p>${produto.preco}</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <button
                                class="btn btn-outline-secondary"
                                onclick="diminuir(${index})">
                                -
                            </button>
                            <span class="fs-5">
                                ${produto.quantidade}
                            </span>
                            <button
                                class="btn btn-outline-secondary"
                                onclick="aumentar(${index})">
                                +
                            </button>
                        </div>
                        <h5>
                            Subtotal:
                            R$ ${subtotal.toFixed(2).replace(".", ",")}
                        </h5>
                        <button
                            class="btn btn-danger"
                            onclick="remover(${index})">
                            Remover
                        </button>
                    </div>
                </div>
            </div>
        </div>
        `;
    });
    lista.innerHTML = html;
    totalTexto.innerHTML =
        `<h3>Total: R$ ${total.toFixed(2).replace(".", ",")}</h3>`;
}
function aumentar(index) {
    carrinho[index].quantidade++;
    salvarCarrinho();
    mostrarCarrinho();
}
function diminuir(index) {
    if (carrinho[index].quantidade > 1) {
        carrinho[index].quantidade--;
    }
    salvarCarrinho();
    mostrarCarrinho();
}
function remover(index) {
    carrinho.splice(index, 1);
    salvarCarrinho();
    mostrarCarrinho();
}
mostrarCarrinho();
const finalizar = document.getElementById("finalizarCompra");
if (finalizar) {
    finalizar.onclick = function () {
        if (carrinho.length === 0) {
            alert("Seu carrinho está vazio.");
            return;
        }
        alert("Compra finalizada com sucesso!");
        localStorage.removeItem("carrinho");
        carrinho = [];
        mostrarCarrinho();
    };
}