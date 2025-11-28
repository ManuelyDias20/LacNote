<?php
include("conexão.php");

  <meta charset="UTF-8">
  <title>LacNote</title>
 <link rel="stylesheet" href="prenhez.css">
 <?php
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomeMatriz = mysqli_real_escape_string($conn, $_POST["idMatriz"]);
    $data = mysqli_real_escape_string($conn, $_POST["data"]);
    $nomeMacho = mysqli_real_escape_string($conn, $_POST["idMacho"]);
    $hoje = date('Y-m-d');

    if ($data > $hoje) {
        echo "<p style='color:red;'>A data de prenhez não pode ser no futuro!</p>";
    } elseif (empty($nomeMatriz) || empty($data) || empty($nomeMacho)) {
        echo "<p style='color:red;'>Preencha todos os campos.</p>";
    } else {

        $sqlMatriz = "
            SELECT idAnimal, tipo 
            FROM animal 
            WHERE nome = '$nomeMatriz'
        ";
        $resMatriz = mysqli_query($conn, $sqlMatriz);

        $sqlMacho = "
            SELECT idAnimal, tipo 
            FROM animal 
            WHERE nome = '$nomeMacho'
        ";
        $resMacho = mysqli_query($conn, $sqlMacho);

        if (mysqli_num_rows($resMatriz) > 0 && mysqli_num_rows($resMacho) > 0) {

            $matriz = mysqli_fetch_assoc($resMatriz);
            $touro = mysqli_fetch_assoc($resMacho);

            if (strtolower($matriz['tipo']) !== 'matriz') {
                echo "<p style='color:red;'>O animal informado como matriz não é uma matriz.</p>";
            } elseif (strtolower($touro['tipo']) !== 'macho') {
                echo "<p style='color:red;'>O animal informado como touro não é macho.</p>";
            } else {
                $idF = $matriz['idAnimal'];
                $idM = $touro['idAnimal'];

                $sqlInsert = "
                    INSERT INTO prenhez (idMatriz, data, idMacho, confirmada)
                    VALUES ('$idF', '$data', '$idM', 0)
                ";

                if (mysqli_query($conn, $sqlInsert)) {
                    echo "<p style='color:green;'>Prenhez registrada com sucesso!</p>";
                } else {
                    echo "<p style='color:red;'>Erro ao registrar prenhez: " . mysqli_error($conn) . "</p>";
                }
            }
        } else {
            echo "<p style='color:red;'>Animal não encontrado! Verifique os nomes digitados.</p>";
        }
    }

    mysqli_close($conn);
}
?>
