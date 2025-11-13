<?php
require 'db.php';

$respostas = $_POST['resposta'] ?? [];
$setor = $_POST['setor'] ?? null;

$acertos = 0;
$total = count($respostas);

// Se não houver respostas, redireciona de volta (ou mostra mensagem)
if ($total === 0) {
    header("Location: quiz.php");
    exit;
}

// Buscar as questões correspondentes (por id) de forma segura
$ids = array_keys($respostas);
$ids_int = array_map('intval', $ids);
$placeholders = implode(',', array_fill(0, count($ids_int), '?'));
$sql = "SELECT * FROM questoes WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$types = str_repeat('i', count($ids_int));
$stmt->bind_param($types, ...$ids_int);
$stmt->execute();
$result = $stmt->get_result();

// Mapear questões por id
$questoes = [];
while ($q = $result->fetch_assoc()) {
    $questoes[$q['id']] = $q;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Resultado - Quiz Jurídico</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="ladir1.png" alt="Logo do Sistema">
        <h1>Quiz Jurídico - Resultado</h1>
    </div>
    <nav>
        <a class="btn" href="quiz.php">Quiz</a>
    </nav>
</header>

<main>
    <h2>Resultado do Quiz <?= $setor ? "— ".htmlspecialchars($setor) : "" ?></h2>

    <?php foreach ($respostas as $id => $respUsuario) {
        $id = intval($id);
        if (!isset($questoes[$id])) continue; // segurança: pular se não existir

        $q = $questoes[$id];
        $correta = strtoupper($q['correta']);
        $respUsuario = strtoupper($respUsuario);

        echo "<div style='margin-bottom:16px; padding:12px; border-radius:8px; background:#fff;'>";
        echo "<strong>".nl2br(htmlspecialchars($q['pergunta']))."</strong><br><br>";

        if ($respUsuario === $correta) {
            $acertos++;
            echo "<p style='color: #0c7a0c; font-weight:bold;'>✅ Correto! Você marcou: {$respUsuario}</p>";
        } else {
            echo "<p style='color: #b91c1c; font-weight:bold;'>❌ Errado. Você marcou: {$respUsuario} — Resposta correta: {$correta}</p>";
            if (!empty($q['link_explicacao'])) {
                $link = htmlspecialchars($q['link_explicacao']);
                echo "<p><a href='{$link}' target='_blank'>📘 Ver explicação</a></p>";
            }
        }

        echo "</div>";
    } ?>

    <h3>Você acertou <?= $acertos ?> de <?= $total ?> perguntas.</h3>

    <div style="margin-top:18px;">
        <form method="post" action="quiz.php" style="display:inline;">
            <button class="btn" type="submit" name="setor" value="<?= htmlspecialchars($setor) ?>">Refazer mesmo setor</button>
        </form>
        <a class="btn" href="quiz.php" style="margin-left:8px;">Voltar aos setores</a>
        <a class="btn" href="admin.php" style="margin-left:8px;">Painel Admin</a>
    </div>
</main>
</body>
</html>
