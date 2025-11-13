<?php
require 'db.php';

// Adicionar nova questão
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nova_questao'])) {
    $setor = $_POST['setor'];
    $pergunta = $_POST['pergunta'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correta = $_POST['correta'];
    $link = $_POST['link'];

    $sql = "INSERT INTO questoes (setor, pergunta, alternativa_a, alternativa_b, alternativa_c, alternativa_d, correta, link_explicacao)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $setor, $pergunta, $a, $b, $c, $d, $correta, $link);
    $stmt->execute();
    $msg = "<p class='msg-sucesso'>✅ Questão adicionada com sucesso!</p>";
}

// Excluir questão
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $conn->query("DELETE FROM questoes WHERE id = $id");
    $msg = "<p class='msg-erro'>❌ Questão removida com sucesso!</p>";
}

$result = $conn->query("SELECT * FROM questoes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel do Administrador - Quiz Jurídico</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="ladir1.png" alt="Logo do Sistema">
        <h1>Quiz Jurídico - Painel do Administrador</h1>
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
    <legend><strong>Adicionar nova questão</strong></legend>
    <form method="post">
        <input type="hidden" name="nova_questao" value="1">

        <label>Setor / Assunto:</label>
        <select name="setor" required>
            <option value="">Selecione...</option>
            <option value="Direito Penal">Direito Penal</option>
            <option value="Direito Administrativo">Direito Administrativo</option>
            <option value="Direito Constitucional">Direito Constitucional</option>
            <option value="Direito Processual Penal">Direito Processual Penal</option>
            <option value="Outros">Outros</option>
        </select><br><br>

        <label>Pergunta:</label>
        <textarea name="pergunta" required></textarea><br><br>

        <label>A:</label><input type="text" name="a" required><br>
        <label>B:</label><input type="text" name="b" required><br>
        <label>C:</label><input type="text" name="c" required><br>
        <label>D:</label><input type="text" name="d" required><br><br>

        <label>Correta (A, B, C ou D):</label>
        <input type="text" name="correta" maxlength="1" required><br><br>

        <label>Link da explicação (opcional):</label>
        <input type="url" name="link"><br><br>

        <button type="submit">💾 Salvar Questão</button>
    </form>
    </fieldset>

    <h3>Questões Cadastradas</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Setor</th>
            <th>Pergunta</th>
            <th>Correta</th>
            <th>Ações</th>
        </tr>
        <?php while($q = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $q['id'] ?></td>
            <td><?= htmlspecialchars($q['setor']) ?></td>
            <td><?= htmlspecialchars(mb_strimwidth($q['pergunta'], 0, 80, '...')) ?></td>
            <td><?= strtoupper($q['correta']) ?></td>
            <td>
                <a class="btn" href="editar.php?id=<?= $q['id'] ?>">✏️ Editar</a>
                <a class="btn" href="admin.php?excluir=<?= $q['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta questão?')">🗑️ Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</main>
</body>
</html>
