const botoes = document.querySelectorAll(".ver-produto"); 
    botoes.forEach(botao => {
        botao.addEventListener("click", function(){
            document.getElementById("modalNome").textContent = this.dataset.nome;
            document.getElementById("modalTitulo").textContent = this.dataset.nome;
            document.getElementById("modalPreco").textContent = this.dataset.preco;
            document.getElementById("modalDescricao").textContent = this.dataset.descricao;
            document.getElementById("modalImagem").src = this.dataset.imagem;
            quantidade = 1;
            document.getElementById("quantidade").value = 1;
        });
    });
    let quantidade = 1;
    document.getElementById("mais").addEventListener("click", function(){
        quantidade++;
        document.getElementById("quantidade").value = quantidade;
    });
    document.getElementById("menos").addEventListener("click", function(){
        if(quantidade > 1){
            quantidade--;
            document.getElementById("quantidade").value = quantidade;
        }
    });
document.getElementById("adicionarCarrinho").addEventListener("click", function () {
    const produto = {
        nome: document.getElementById("modalTitulo").textContent,
        preco: document.getElementById("modalPreco").textContent,
        imagem: document.getElementById("modalImagem").src,
        quantidade: Number(document.getElementById("quantidade").value)
    };
    let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
    const existente = carrinho.find(item => item.nome === produto.nome);
        if (existente) {
            existente.quantidade += produto.quantidade;
        } else {
                carrinho.push(produto);
        }
        localStorage.setItem("carrinho", JSON.stringify(carrinho));
        atualizarContador();
        alert("Produto adicionado ao carrinho!");
    });
