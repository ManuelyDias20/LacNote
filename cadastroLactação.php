<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LacNote - Novo Cadastro</title>
    <link rel="stylesheet" href="clac.css">
</head>
<body>

 <div class="topo">
            <img src="logolac.png" class="logo">
        </div>
        
<?php
include("conexão.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomeMatriz = $_POST["idMatriz"];
    $data = $_POST["data"];
    $turno = $_POST["turno"];
    $litros = $_POST["litros"];
    $hoje = date('Y-m-d');

    if ($data > $hoje) {
        echo "A data de lactação não pode ser no futuro!";
        exit;
    }

    if (empty($nomeMatriz) || empty($data) || empty($litros)) {
        echo "<p> Preencha todos os campos obrigatórios.</p>";
    } else {

        $sql = "SELECT idAnimal, tipo FROM animal WHERE nome = '$nomeMatriz'";
        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {

            $dados = mysqli_fetch_assoc($res);

            if (strtolower($dados["tipo"]) !== "matriz") {
                echo "<p> Esse animal não é uma matriz, portanto não pode registrar lactação. </p>";
                $conn->close();
                exit;
            }

            $id = $dados["idAnimal"];

            $sqlInsert = "INSERT INTO lactacao (idMatriz, data, turno, litros)
                          VALUES ('$id', '$data', '$turno', '$litros')";

            if ($conn->query($sqlInsert) === TRUE) {
                echo "Lactação registrada com sucesso!";
            } else {
                echo "<p> Erro ao registrar lactação: " . $conn->error . "</p>";
            }

        } else {
            echo "Animal não encontrado!";
        }
    }

    $conn->close();
}
?>


<div class="container">

    <h2 class="subtitulo">Produção de Leite - Cadastro</h2>

    <form method="POST" action="">
        <input type="text" name="idMatriz" placeholder="Animal" required>
        <input type="text" name="litros" placeholder="Litros" required>
        <input type="date" name="data" placeholder="Data" required>
        <div>
                <label for="turno">Turno:</label>
                <select name="turno" required>
                    <option value="">Selecione...</option>
                    <option value="manha">Manhã</option>
                    <option value="tarde">Tarde</option>
                    <option value="noite">Noite</option>
                </select>
            </div>
        <center>
            <button type="submit" class="botao">SALVAR</button><br>
            <br>
            <a class="botoesVoltar" href="index.php">Voltar</a>
        </center>
        
    </form>
</div>

</body>
</html>
