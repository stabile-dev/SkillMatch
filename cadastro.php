<?php
include("conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $ensinar = $_POST['ensinar'] ?? '';
    $aprender = $_POST['aprender'] ?? '';

    $sql = "INSERT INTO usuarios (nome, email, senha, habilidade_ensinar, habilidade_aprender) 
            VALUES ('$nome', '$email', '$senha', '$ensinar', '$aprender')";

    if (mysqli_query($conexao, $sql)) {
        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar: " . mysqli_error($conexao);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - SkillMatch</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="index.html">
                <img src="images/logo.png" alt="Logo SkillMatch">
                <span>SkillMatch</span>
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="como-funciona.html">Como Funciona</a></li>
                <li><a href="sobre.html">Sobre Nós</a></li>
                <li><a href="cadastro.php" class="active">Cadastro</a></li>
                <li><a href="contato.html">Contatos</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h2>Cadastre seu interesse</h2>
            <p class="form-subtitle">Faça parte da nossa lista de espera e seja um dos primeiros usuários a testar o SkillMatch!</p>
            
            <form action="cadastro.php" method="POST">
                <div class="campo-grupo">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
                </div>

                <div class="campo-grupo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>

                <div class="campo-grupo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>
                </div>

                <div class="campo-grupo">
                    <label for="ensinar">Habilidade que deseja ensinar</label>
                    <input type="text" id="ensinar" name="ensinar" placeholder="Ex: Programação Básica, Violão, Inglês..." required>
                </div>

                <div class="campo-grupo">
                    <label for="aprender">Habilidade que deseja aprender</label>
                    <input type="text" id="aprender" name="aprender" placeholder="Ex: Design, Fotografia, Espanhol..." required>
                </div>

                <button type="submit" class="btn-enviar">Cadastrar Interesse</button>
            </form>
        </div>
    </main>

    <?php if (!empty($mensagem)) { echo "<script>alert('$mensagem');</script>"; } ?>
</body>
</html>