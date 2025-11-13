<?php
require 'db.php';
$sql = "SELECT setor, COUNT(*) AS total FROM questoes GROUP BY setor ORDER BY setor";
$result = $conn->query($sql);
$totalGeral = 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Estatísticas - Quiz Jurídico</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="ladir1.png" alt="Logo do Sistema">
        <h1>Quiz Jurídico - Estatísticas</h1>
    </div>
    <nav>
        <a class="btn" href="admin.php">Admin</a>
        <a class="btn" href="quiz.php">Quiz</a>
        <a class="btn" href="estatisticas.php">Estatísticas</a>
    </nav>
</header>

<main>
<h2>📊 Estatísticas de Questões por Setor</h2>
<table>
<tr>
    <th>Setor / Assunto</th>
    <th>Total de Questões</th>
</tr>
<?php while ($row = $result->fetch_assoc()) {
    $totalGeral += $row['total']; ?>
<tr>
    <td><?= htmlspecialchars($row['setor']) ?></td>
    <td align="center"><?= $row['total'] ?></td>
</tr>
<?php } ?>
<tr style="font-weight:bold;">
    <td>Total Geral</td>
    <td align="center"><?= $totalGeral ?></td>
</tr>
</table>
</main>
</body>
</html>
