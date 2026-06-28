function atualizarContador() {
    let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
    let totalItens = 0;
    carrinho.forEach(produto => {
        totalItens += produto.quantidade;
    });
    const contador = document.getElementById("contadorCarrinho");
    if (!contador) return;
    contador.textContent = totalItens;
    if (totalItens == 0) {
        contador.style.display = "none";
    } else {
        contador.style.display = "inline-block";
    }
}
atualizarContador();