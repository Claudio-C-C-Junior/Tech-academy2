<?php
include 'paginas/conexao.php';
$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cadastrar"])) {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senhaDigitada = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    if ($senhaDigitada != $confirmar) {
    $mensagem = "As senhas não coincidem.";
    } else {
    $senha = password_hash($senhaDigitada, PASSWORD_DEFAULT);
    $verifica = $conexao->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
    $verifica->bind_param("s", $email);
    $verifica->execute();
    $verifica->store_result();
    if ($verifica->num_rows > 0) {
        $mensagem = "Este e-mail já está cadastrado.";
    } else {
        $stmt = $conexao->prepare("INSERT INTO usuarios(nome,email,senha) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nome, $email, $senha);
        if($stmt->execute()){
            $mensagem = "Cadastro realizado com sucesso!";
        }else{
            $mensagem = "Erro ao cadastrar usuário.";
        }
    }
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["entrar"])) {
    $email = trim($_POST["email_login"]);
    $senha = $_POST["senha_login"];
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($senha, $usuario["senha"])) {
        $_SESSION["usuario"] = $usuario["nome"];
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        echo "<script>window.location='home';</script>";
        exit;
        } else {
            $mensagem = "Senha incorreta.";
        }
    } else {
        $mensagem = "Usuário não encontrado.";
    }
}
?>
<div class="container my-5">
    <h1 class="text-center fw-bold mb-2"> Minha Conta </h1>
    <?php if($mensagem != ""): ?>
    <div class="alert alert-info">
    <?= $mensagem ?>
    </div>
    <?php endif; ?>
    <p class="text-center text-muted mb-5">
        Faça login ou crie sua conta para continuar.
    </p>
    <div class="row g-5">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="mb-4 text-center"> Login </h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"> E-mail </label>
                            <input type="email" name="email_login" class="form-control" 
                            placeholder="Digite seu e-mail" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label"> Senha </label>
                            <input type="password" name="senha_login" class="form-control" 
                            placeholder="Digite sua senha" required>
                        </div>
                        <div class="text-end mb-3"><a href="erro.php" class="text-decoration-none">Esqueceu sua senha?</a>
                        </div>
                        <button class="btn btn-primary w-100" type="submit" name="entrar"> Entrar </button>
                    </form>
                </div>
            </div>
        </div>
      <div class="col-lg-6">
          <div class="card shadow-sm border-0">
              <div class="card-body p-4">
                  <h3 class="mb-4 text-center"> Cadastro </h3>
                  <form method="POST">
                      <div class="mb-3">
                          <label class="form-label"> Nome Completo </label>
                          <input type="text" name="nome" class="form-control" placeholder="Digite seu nome">
                      </div>
                      <div class="mb-3">
                          <label class="form-label"> E-mail </label>
                          <input type="email" name="email" class="form-control" placeholder="Digite seu e-mail">
                      </div>
                      <div class="mb-3">
                          <label class="form-label"> Senha </label>
                          <input type="password" name="senha" class="form-control" placeholder="Crie uma senha">
                      </div>
                      <div class="mb-4">
                          <label class="form-label"> Confirmar Senha </label>
                          <input type="password" name="confirmar" class="form-control" placeholder="Repita sua senha">
                      </div>
                        <button class="btn btn-success w-100" type="submit" name="cadastrar"> Criar Conta </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>