<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>LacNote - Primeiro Acesso</title>
    <link rel="stylesheet" href="cad.css">
</head>
<body>

<?php
include("conexão.php");
session_start();

if (isset($_POST['btn-cadastrar'])):
    $erros = [];

    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha1 = $_POST['senha1'];
    $senha2 = $_POST['senha2'];

    if (empty($nome) || empty($email) || empty($senha1) || empty($senha2)):
        $erros[] = "<li>Os campos nome / e-mail / senha precisam ser preenchidos.</li>";
    else:
        $sql = "SELECT email FROM usuario WHERE email = '$email'";
        $resultado = mysqli_query($conn, $sql);

        if (mysqli_num_rows($resultado) > 0):
            $erros[] = "<li>Esse e-mail já existe.</li>";
        elseif ($senha1 != $senha2):
            $erros[] = "<li>As duas senhas precisam ser iguais.</li>";
        else:
            $senhaHash = password_hash($senha1, PASSWORD_DEFAULT);
            $sqlInsert = "INSERT INTO usuario (usuario, email, senha) VALUES ('$nome', '$email', '$senhaHash')";
            $insert = mysqli_query($conn, $sqlInsert);

            if ($insert):
                echo "<script>alert('Usuário cadastrado com sucesso!'); window.location.href='login.php';</script>";
                exit;
            else:
                $erros[] = "<li>Não foi possível cadastrar o usuário. Tente novamente.</li>";
            endif;
        endif;
    endif;
endif;

if (!empty($erros)):
    foreach ($erros as $erro):
        echo $erro;
    endforeach;
endif;
?>

<div class="container">

        <div class="topo">
            <img src="logolac.png" class="logo">
        </div>

    <h2 class="titulo">Cadastrar</h2>

    <form method="POST" action="">
        <input type="text" name="nome" placeholder="Nome completo" required>
        <input type="email" name="email" placeholder="E-mail" required>
        <input type="password" name="senha1" placeholder="Senha" required>
        <input type="password" name="senha2" placeholder="Repita a senha" required>

        <button type="submit" name="btn-cadastrar" class="botao">SALVAR</button>
    </form>
</div>

</body>
</html>

