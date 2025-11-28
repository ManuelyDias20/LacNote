<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LacNote - Novo Cadastro</title>
    <link rel="stylesheet" href="can.css">
</head>
<body>
<div class="topo">
    <img src="logolac.png" class="logo">
</div>
<?php
include('conexão.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $dataNascimento = mysqli_real_escape_string($conn, $_POST['data']);
    $tipo = mysqli_real_escape_string($conn, $_POST["tipo"]);
    $nomePai = mysqli_real_escape_string($conn, $_POST['nomePai']);
    $nomeMae = mysqli_real_escape_string($conn, $_POST['nomeMae']);
    $hoje = date('Y-m-d');

    if ($dataNascimento > $hoje) {
        echo "<p style='color:red;'>A data de nascimento não pode ser no futuro!</p>";
    } else {

        $idPai = $idMae = null;
        $dataPai = $dataMae = null;

        if (!empty($nomePai)) {
            $resPai = mysqli_query($conn, "SELECT idAnimal, dataNascimento FROM animal WHERE nome = '$nomePai'");
            if ($resPai && mysqli_num_rows($resPai) > 0) {
                $pai = mysqli_fetch_assoc($resPai);
                $idPai = $pai['idAnimal'];
                $dataPai = $pai['dataNascimento'];
            } else {
                $nomePai = "NULL";
            }
        }

        if (!empty($nomeMae)) {
            $resMae = mysqli_query($conn, "SELECT idAnimal, dataNascimento FROM animal WHERE nome = '$nomeMae'");
            if ($resMae && mysqli_num_rows($resMae) > 0) {
                $mae = mysqli_fetch_assoc($resMae);
                $idMae = $mae['idAnimal'];
                $dataMae = $mae['dataNascimento'];
            } else {
                $nomeMae = "NULL";
            }
        }

        if (($dataPai && $dataPai > $dataNascimento) || ($dataMae && $dataMae > $dataNascimento)) {
            echo "<p style='color:red;'>Erro: o pai e/ou a mãe não podem ser mais novos que o filho!</p>";
        } else {

            $sqlInsert = "INSERT INTO animal (nome, tipo, dataNascimento, nomePai, nomeMae, idPai, idMae)
                          VALUES (
                              '$nome',
                              '$tipo',
                              '$dataNascimento',
                              " . ($nomePai !== "NULL" ? "'$nomePai'" : "NULL") . ",
                              " . ($nomeMae !== "NULL" ? "'$nomeMae'" : "NULL") . ",
                              " . ($idPai ? $idPai : "NULL") . ",
                              " . ($idMae ? $idMae : "NULL") . "
                          )";

            if (mysqli_query($conn, $sqlInsert)) {
                echo "<p style='color:green;'>Animal cadastrado com sucesso!</p>";
            } else {
                echo "<p style='color:red;'>Erro ao cadastrar: " . mysqli_error($conn) . "</p>";
            }
        }
    }
}

$conn->close();
?>

<div class="container">
    <h2 class="subtitulo">Novo Cadastro</h2>

    <form method="POST" action="">
        <div>
            <label for="tipo">Tipo do animal:</label>
            <select name="tipo" required>
                <option value="">Selecione...</option>
                <option value="macho">Macho</option>
                <option value="matriz">Fêmea</option>
                <option value="cria">Cria</option>
            </select>
        </div>

        <input type="text" name="nome" placeholder="Nome" required>
        <input type="date" name="data" placeholder="Data de nascimento" required>
        <input type="text" name="nomePai" placeholder="Nome do Pai">
        <input type="text" name="nomeMae" placeholder="Nome da Mãe">

        <center>
            <button type="submit" class="botao">SALVAR</button>
            <button class="botoesVoltar"><a href="index.php">Voltar</a></button>
        </center>
    </form>
</div>

</body>
</html>
