<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>LacNote</title>
  <link rel="stylesheet" href="conlac.css">
</head>
<body>
<header class="topo">
  <img src="logolac.png" class="logo" alt="LacNote">
</header>

<?php
include('conexão.php');

$animal = $_POST['animal'] ?? '';
$data = $_POST['data'] ?? date('Y-m-d');

$animal = mysqli_real_escape_string($conn, $animal);
$data = mysqli_real_escape_string($conn, $data);

$diaria = ['manha' => 0, 'tarde' => 0, 'noite' => 0];
$semanal = 0;
$mensal = 0;
$anual = 0;

if (!empty($animal)) {

    $sql = "SELECT idAnimal, tipo FROM animal WHERE nome = '$animal'";
    $resultAnimal = mysqli_query($conn, $sql);

    if ($resultAnimal && mysqli_num_rows($resultAnimal) > 0) {

        $row = mysqli_fetch_assoc($resultAnimal);
        $idMatriz = $row['idAnimal'];
        $tipo = $row['tipo'];

        if ($tipo == 'matriz') {

            // ======= PRODUÇÃO DIÁRIA =======
            $sql_diaria = "
                SELECT 
                    SUM(CASE WHEN turno = 'manha' THEN litros ELSE 0 END) AS manha,
                    SUM(CASE WHEN turno = 'tarde' THEN litros ELSE 0 END) AS tarde,
                    SUM(CASE WHEN turno = 'noite' THEN litros ELSE 0 END) AS noite
                FROM lactacao
                WHERE idMatriz = '$idMatriz'
                AND data = '$data'
            ";

            $res_diaria = $conn->query($sql_diaria);
            if ($res_diaria && $res_diaria->num_rows > 0) {
                $diaria = $res_diaria->fetch_assoc();
            }

            // ======= PRODUÇÃO SEMANAL =======
            $sql_semanal = "
                SELECT SUM(litros) AS total
                FROM lactacao
                WHERE idMatriz = '$idMatriz'
                AND data BETWEEN DATE_SUB('$data', INTERVAL 7 DAY) AND '$data'
            ";
            $res_semanal = $conn->query($sql_semanal);
            $semanal = $res_semanal->fetch_assoc()['total'] ?? 0;

            // ======= PRODUÇÃO MENSAL =======
            $sql_mensal = "
                SELECT SUM(litros) AS total
                FROM lactacao
                WHERE idMatriz = '$idMatriz'
                AND data BETWEEN DATE_SUB('$data', INTERVAL 30 DAY) AND '$data'
            ";
            $res_mensal = $conn->query($sql_mensal);
            $mensal = $res_mensal->fetch_assoc()['total'] ?? 0;

            // ======= PRODUÇÃO ANUAL =======
            $sql_anual = "
                SELECT SUM(litros) AS total
                FROM lactacao
                WHERE idMatriz = '$idMatriz'
                AND data BETWEEN DATE_SUB('$data', INTERVAL 365 DAY) AND '$data'
            ";
            $res_anual = $conn->query($sql_anual);
            $anual = $res_anual->fetch_assoc()['total'] ?? 0;
        }
        else {
            echo "<p style='color:red; text-align:center;'>O animal não é uma matriz!</p>";
        }
    }
    else {
        echo "<p style='color:red; text-align:center;'>Animal não encontrado!</p>";
    }
}
?>

<div id="producao-consultas" class="container ativo">
  <h2 class="subtitulo">Produção de Leite - Consultas</h2>

  <form method="POST" action="">
    <input id="animal" name="animal" type="search" placeholder="Buscar animal..." 
           value="<?= htmlspecialchars($animal) ?>" required />

    <input id="data" name="data" type="date"
       value="<?= htmlspecialchars($data) ?>" required />

    <button class="btn" type="submit">Buscar</button>
  </form>

  <?php if (!empty($animal)): ?>
    <h3>Resultados para: <strong><?= htmlspecialchars($animal) ?></strong> em <?= $data ?></h3>
  <?php endif; ?>

  <div>
    <button class="btn" onclick="mostrarTela('producao-diaria')">Diário</button>
    <button class="btn" onclick="mostrarTela('producao-semanal')">Semanal</button>
    <button class="btn" onclick="mostrarTela('producao-mensal')">Mensal</button>
    <button class="btn" onclick="mostrarTela('producao-anual')">Anual</button>   
  </div>

  <center><button class="btn"><a href="index.php">Voltar</a></button></center>
</div>

<!-- DIÁRIA -->
<div id="producao-diaria" class="container">
  <h2 class="subtitulo">Produção de Leite - Por Turno</h2>
  <label>Manhã:</label><input type="text" value="<?= $diaria['manha'] ?> Litros"><br>
  <label>Tarde:</label><input type="text" value="<?= $diaria['tarde'] ?> Litros"><br>
  <label>Noite:</label><input type="text" value="<?= $diaria['noite'] ?> Litros"><br><br>
  <button class="btn" onclick="mostrarTela('producao-consultas')">Voltar</button>
</div>

<!-- SEMANAL -->
<div id="producao-semanal" class="container">
  <h2 class="subtitulo">Produção Semanal</h2>
  <label>Total:</label><input type="text" value="<?= $semanal ?> Litros"><br><br>
  <button class="btn" onclick="mostrarTela('producao-consultas')">Voltar</button>
</div>

<!-- MENSAL -->
<div id="producao-mensal" class="container">
  <h2 class="subtitulo">Produção Mensal</h2>
  <label>Total:</label><input type="text" value="<?= $mensal ?> Litros"><br><br>
  <button class="btn" onclick="mostrarTela('producao-consultas')">Voltar</button>
</div>

<!-- ANUAL -->
<div id="producao-anual" class="container">
  <h2 class="subtitulo">Produção Anual</h2>
  <label>Total:</label><input type="text" value="<?= $anual ?> Litros"><br><br>
  <button class="btn" onclick="mostrarTela('producao-consultas')">Voltar</button>
</div>

<script>
function mostrarTela(id) {
  document.querySelectorAll('.container').forEach(div => div.classList.remove('ativo'));
  document.getElementById(id).classList.add('ativo');
}
</script>

</body>
</html>
