<?php
require 'db.php';

$setorSelecionado = $_POST['setor'] ?? null;

if ($setorSelecionado) {
    // Busca 5 questões aleatórias do setor selecionado
    $stmt = $conn->prepare("SELECT * FROM questoes WHERE setor = ? ORDER BY RAND() LIMIT 5");
    $stmt->bind_param("s", $setorSelecionado);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Lista de setores disponíveis
    $setores = $conn->query("SELECT DISTINCT setor FROM questoes ORDER BY setor");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Quiz - Quiz Jurídico</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="ladir1.png" alt="Logo do Sistema">
        <h1>Quiz Jurídico - Quiz</h1>
    </div>
    <nav>
        <a class="btn" href="quiz.php">Quiz</a>
    </nav>
</header>

<main>
<?php if (!$setorSelecionado) { ?>
    <h2>Escolha o Setor / Assunto</h2>
    <form method="post">
        <label>Setor:</label>
        <select name="setor" required>
            <option value="">Selecione...</option>
            <?php while ($s = $setores->fetch_assoc()) { ?>
                <option value="<?= htmlspecialchars($s['setor']) ?>"><?= htmlspecialchars($s['setor']) ?></option>
            <?php } ?>
        </select>
        <br><br>
        <button type="submit">Iniciar Quiz</button>
    </form>

    <?php if ($setores->num_rows == 0) { ?>
        <p style="margin-top:15px;">Nenhum setor encontrado. Adicione questões no painel administrador.</p>
    <?php } ?>

<?php } else { ?>

    <h2>Quiz — <?= htmlspecialchars($setorSelecionado) ?></h2>

    <?php if ($result->num_rows == 0) { ?>
        <p>Não há questões cadastradas para este setor. <a href="admin.php">Adicionar questões</a>.</p>
    <?php } else { ?>
    <form method="post" action="resultado.php">
        <input type="hidden" name="setor" value="<?= htmlspecialchars($setorSelecionado) ?>">
        <?php $i = 1; while ($q = $result->fetch_assoc()) { ?>
            <div style="margin-bottom:20px; padding:12px; border-radius:8px; background:#fff;">
                <strong>Questão <?= $i ?>:</strong>
                <p style="margin:8px 0 12px;"><?= nl2br(htmlspecialchars($q['pergunta'])) ?></p>

                <label style="display:block; margin-bottom:6px;">
                    <input type="radio" name="resposta[<?= $q['id'] ?>]" value="A" required>
                    <?= htmlspecialchars($q['alternativa_a']) ?>
                </label>
                <label style="display:block; margin-bottom:6px;">
                    <input type="radio" name="resposta[<?= $q['id'] ?>]" value="B">
                    <?= htmlspecialchars($q['alternativa_b']) ?>
                </label>
                <label style="display:block; margin-bottom:6px;">
                    <input type="radio" name="resposta[<?= $q['id'] ?>]" value="C">
                    <?= htmlspecialchars($q['alternativa_c']) ?>
                </label>
                <label style="display:block; margin-bottom:6px;">
                    <input type="radio" name="resposta[<?= $q['id'] ?>]" value="D">
                    <?= htmlspecialchars($q['alternativa_d']) ?>
                </label>
            </div>
        <?php $i++; } ?>

        <button type="submit">Enviar Respostas</button>
    </form>
    <?php } ?>

    <p style="margin-top:15px;"><a href="quiz.php">⬅ Voltar à lista de setores</a></p>

<?php } ?>
</main>
</body>
</html>
