<?php
include 'paginas/conexao.php';
$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $assunto = trim($_POST["assunto"]);
    $texto = trim($_POST["mensagem"]);
    $stmt = $conexao->prepare("
        INSERT INTO mensagens
        (nome, email, assunto, mensagem)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $nome, $email, $assunto, $texto);
    if ($stmt->execute()) {
        $mensagem = "Mensagem enviada com sucesso!";
    } else {
        $mensagem = "Erro ao enviar a mensagem.";
    }
}
?>
<div class="container my-5">
    <h1 class="text-center fw-bold mb-2"> Entre em Contato </h1>
    <?php if($mensagem != ""): ?>
    <div class="alert alert-success">
    <?= $mensagem ?>
    </div>
    <?php endif; ?>
    <p class="text-center text-muted mb-5">
        Tem alguma dúvida? Envie uma mensagem para nossa equipe.
    </p>
    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"> Nome </label>
                            <input type="text" name="nome" class="form-control" placeholder="Digite seu nome">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"> E-mail </label>
                            <input type="email" name="email" class="form-control" placeholder="Digite seu e-mail">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"> Assunto </label>
                            <input type="text" name="assunto" class="form-control" placeholder="Digite o assunto">
                        </div>
                        <div class="mb-4">
                            <label class="form-label"> Mensagem </label>
                            <textarea class="form-control" name="mensagem" rows="6" placeholder="Digite sua mensagem"></textarea>
                        </div>
                        <button class="btn btn-primary w-100" type="submit"> Enviar Mensagem </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h3 class="mb-4"> Informações
                    </h3>
                    <h5> Endereço </h5>
                    <p> Av. Irmãos Pereira, 670<br> Campo Mourão - PR </p>
                    <hr>
                    <h5> Telefone </h5>
                    <p> (011) 1406 </p>
                    <hr>
                    <h5> E-mail</h5>
                    <p> contato@TemploTCG.com.br </p>
                    <hr>
                    <h5> Horário </h5>
                    <p> Segunda a Sexta<br> 09:00 às 18:00
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>