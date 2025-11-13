<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = intval($_GET['id']);

// Buscar dados da questão
$stmt = $conn->prepare("SELECT * FROM questoes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Questão não encontrada.</p>";
    exit;
}

$q = $result->fetch_assoc();

// Atualizar dados
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $setor = $_POST['setor'];
    $pergunta = $_POST['pergunta'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correta = strtoupper($_POST['correta']);
    $link = $_POST['link'];

    $sql = "UPDATE questoes 
            SET setor=?, pergunta=?, alternativa_a=?, alternativa_b=?, alternativa_c=?, alternativa_d=?, correta=?, link_explicacao=?
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $setor, $pergunta, $a, $b, $c, $d, $correta, $link, $id);
    $stmt->execute();

    $msg = "<p class='msg-sucesso'>✅ Questão atualizada com sucesso!</p>";

    // Atualizar dados localmente
    $q = array_merge($q, $_POST);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Questão - Quiz Jurídico</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="ladir1.png" alt="Logo do Sistema">
        <h1>Quiz Jurídico - Editar Questão</h1>
    </div>
    <nav>
        <a class="btn" href="admin.php">Admin</a>
        <a class="btn" href="quiz.php">Quiz</a>
        <a class="btn" href="estatisticas.php">Estatísticas</a>
    </nav>
</header>

<main>
    <?= $msg ?? '' ?>

    <fieldset style="margin-bottom:30px;">
    <legend><strong>Editar Questão #<?= $q['id'] ?></strong></legend>

    <form method="post">
        <label>Setor / Assunto:</label>
        <select name="setor" required>
            <option value="">Selecione...</option>
            <option value="Direito Penal" <?= $q['setor']=="Direito Penal" ? "selected" : "" ?>>Direito Penal</option>
            <option value="Direito Administrativo" <?= $q['setor']=="Direito Administrativo" ? "selected" : "" ?>>Direito Administrativo</option>
            <option value="Direito Constitucional" <?= $q['setor']=="Direito Constitucional" ? "selected" : "" ?>>Direito Constitucional</option>
            <option value="Direito Processual Penal" <?= $q['setor']=="Direito Processual Penal" ? "selected" : "" ?>>Direito Processual Penal</option>
            <option value="Outros" <?= $q['setor']=="Outros" ? "selected" : "" ?>>Outros</option>
        </select><br><br>

        <label>Pergunta:</label>
        <textarea name="pergunta" required><?= htmlspecialchars($q['pergunta']) ?></textarea><br><br>

        <label>A:</label>
        <input type="text" name="a" value="<?= htmlspecialchars($q['alternativa_a']) ?>" required><br>

        <label>B:</label>
        <input type="text" name="b" value="<?= htmlspecialchars($q['alternativa_b']) ?>" required><br>

        <label>C:</label>
        <input type="text" name="c" value="<?= htmlspecialchars($q['alternativa_c']) ?>" required><br>

        <label>D:</label>
        <input type="text" name="d" value="<?= htmlspecialchars($q['alternativa_d']) ?>" required><br><br>

        <label>Correta (A, B, C ou D):</label>
        <input type="text" name="correta" maxlength="1" value="<?= htmlspecialchars($q['correta']) ?>" required><br><br>

        <label>Link da explicação (opcional):</label>
        <input type="url" name="link" value="<?= htmlspecialchars($q['link_explicacao']) ?>"><br><br>

        <button type="submit">💾 Salvar Alterações</button>
        <a href="admin.php" class="btn" style="margin-left:8px;">⬅ Voltar</a>
    </form>
    </fieldset>
</main>
</body>
</html>
