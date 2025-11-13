<?php
// agenda.php
session_start();
require 'db.php'; // deve fornecer $pdo (PDO) como no seu projeto

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_nome'])) {
    echo "Acesso negado. Faça login.";
    exit;
}

$usuario = $_SESSION['usuario_nome'];

// Tratamento de ações: criar, editar, deletar
$action = $_REQUEST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'create' || $action === 'edit')) {
    // Recebe campos do formulário
    $title = trim($_POST['title'] ?? '');
// Converte o formato do HTML (2025-10-09T15:30) para formato MySQL (2025-10-09 15:30:00)
// Combina data e hora em formato MySQL
$event_date = trim($_POST['event_date'] ?? '');
$event_time = trim($_POST['event_time'] ?? '');

if (!empty($event_date) && !empty($event_time)) {
    $start_datetime = "$event_date $event_time:00";
} else {
    $start_datetime = null;
}


    $duration = (int)($_POST['duration'] ?? 60);
    $location = trim($_POST['location'] ?? '');
    $professor = trim($_POST['professor'] ?? '');
    $students = trim($_POST['students'] ?? ''); // pode ser vírgula separada
    $subject = trim($_POST['subject'] ?? '');
    $created_by = $usuario;

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO events (title, start_datetime, duration_minutes, location, professor, students, subject, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $start_datetime, $duration, $location, $professor, $students, $subject, $created_by]);
        header("Location: agenda.php");
        exit;
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE events SET title = ?, start_datetime = ?, duration_minutes = ?, location = ?, professor = ?, students = ?, subject = ? WHERE id = ?");
        $stmt->execute([$title, $start_datetime, $duration, $location, $professor, $students, $subject, $id]);
        header("Location: agenda.php");
        exit;
    }
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: agenda.php");
    exit;
}

// Para edição: buscar dados do evento
$editingEvent = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $editingEvent = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

// Busca todos os eventos ordenados por data (próximos primeiro)
$stmt = $pdo->query("SELECT * FROM events ORDER BY start_datetime ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Função auxiliar para formatar data/hora
function formatDateTime($dt) {
    if (!$dt) return '';
    $d = new DateTime($dt);
    return $d->format('d/m/Y H:i');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Agenda - LADIR</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f0f4ff; color: #222; margin: 0; padding: 20px; }
        h2 { color: #004080; margin-bottom: 10px; text-align: center; }
        .container { max-width: 1100px; margin: 0 auto; }

        .layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 20px;
            align-items: start;
        }

        /* Painel principal (lista de eventos) */
        .panel {
            background: white;
            border: 2px solid #004080;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        .panel h3 { margin-top: 0; color: #004080; }
        .event {
            border: 1px solid #e6eefc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }

        .event .left {
            flex: 1;
        }

        .event .title { font-weight: bold; color: #d40000; margin-bottom: 6px; }
        .event .meta { color: #444; font-size: 0.95rem; }

        .event .actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
            align-items: flex-end;
        }

        .btn {
            display: inline-block;
            padding: 8px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            color: white;
        }
        .btn-edit { background: #004080; }
        .btn-delete { background: #d40000; }

        /* Form de criação/edição (sidebar) */
        .form-box {
            background: white;
            border: 2px solid #004080;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
        }
        .form-box h3 { margin-top: 0; color: #004080; text-align: center; }
        .form-group { margin-bottom: 12px; }
        label { display:block; font-weight: bold; color:#004080; margin-bottom:6px; }
        input[type="text"], input[type="datetime-local"], input[type="number"], textarea, select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        textarea { min-height: 80px; resize: vertical; }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-primary { background: #d40000; color: white; padding: 10px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; }
        .btn-secondary { background: #004080; color: white; padding: 10px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; }

        /* Responsivo */
        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
        }

        .small { font-size: 0.9rem; color:#666; }
        .no-events { text-align:center; color:#666; padding:30px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Agenda LADIR</h2>

        <div class="layout">
            <!-- Lista de eventos -->
            <div class="panel">
                <h3>Próximos eventos</h3>

                <?php if (empty($events)): ?>
                    <div class="no-events">Nenhum evento cadastrado.</div>
                <?php else: ?>
                    <?php foreach ($events as $e): ?>
                        <div class="event">
                            <div class="left">
                                <div class="title"><?php echo htmlspecialchars($e['title']); ?></div>
                                <div class="meta">
                                    <div><strong>Quando:</strong> <?php echo formatDateTime($e['start_datetime']); ?> — <strong>Duração:</strong> <?php echo (int)$e['duration_minutes']; ?> min</div>
                                    <div><strong>Local:</strong> <?php echo htmlspecialchars($e['location']); ?></div>
                                    <div><strong>Professor:</strong> <?php echo htmlspecialchars($e['professor']); ?></div>
                                    <div><strong>Matéria:</strong> <?php echo htmlspecialchars($e['subject']); ?></div>
                                    <div class="small"><strong>Alunos:</strong> <?php echo nl2br(htmlspecialchars($e['students'])); ?></div>
                                </div>
                            </div>

                            <div class="actions">
                                <a class="btn btn-edit" href="agenda.php?action=edit&id=<?php echo $e['id']; ?>">Editar</a>
                                <a class="btn btn-delete" href="agenda.php?action=delete&id=<?php echo $e['id']; ?>" onclick="return confirm('Excluir este evento?');">Excluir</a>
                                <div class="small">Criado por: <?php echo htmlspecialchars($e['created_by'] ?? '-'); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <!-- Form para criar/editar -->
            <div class="form-box">
                <?php if ($editingEvent): ?>
                    <h3>Editar evento</h3>
                    <?php $ev = $editingEvent; ?>
                    <form method="post" action="agenda.php?action=edit">
                        <input type="hidden" name="id" value="<?php echo (int)$ev['id']; ?>">
                        <div class="form-group">
                            <label>Título do evento</label>
                            <input type="text" name="title" required value="<?php echo htmlspecialchars($ev['title']); ?>">
                        </div>

                        <div class="form-group">
    <label>Data do evento</label>
    <?php
        $dt = $ev['start_datetime'];
        $dateVal = $dt ? (new DateTime($dt))->format('Y-m-d') : '';
        $timeVal = $dt ? (new DateTime($dt))->format('H:i') : '';
    ?>
    <input type="date" name="event_date" required value="<?php echo $dateVal; ?>">
</div>

<div class="form-group">
    <label>Horário de início</label>
    <input type="time" name="event_time" required step="60" value="<?php echo $timeVal; ?>">
</div>


                        <div class="form-group">
                            <label>Duração (minutos)</label>
                            <input type="number" name="duration" required min="1" value="<?php echo (int)$ev['duration_minutes']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Local</label>
                            <input type="text" name="location" value="<?php echo htmlspecialchars($ev['location']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Professor responsável</label>
                            <input type="text" name="professor" value="<?php echo htmlspecialchars($ev['professor']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Alunos integrados (separe por vírgula ou quebra de linha)</label>
                            <textarea name="students"><?php echo htmlspecialchars($ev['students']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Matéria</label>
                            <input type="text" name="subject" value="<?php echo htmlspecialchars($ev['subject']); ?>">
                        </div>

                        <div class="form-actions">
                            <button class="btn-primary" type="submit">Salvar alterações</button>
                            <a class="btn-secondary" href="agenda.php">Cancelar</a>
                        </div>
                    </form>

                <?php else: ?>
                    <h3>Novo evento</h3>
                    <form method="post" action="agenda.php?action=create">
                        <div class="form-group">
                            <label>Título do evento</label>
                            <input type="text" name="title" required placeholder="Ex: Revisão de Prova">
                        </div>

                        <div class="form-group">
    <label>Data do evento</label>
    <input type="date" name="event_date" required>
</div>

<div class="form-group">
    <label>Horário de início</label>
    <input type="time" name="event_time" required step="60">
</div>


                        <div class="form-group">
                            <label>Duração (minutos)</label>
                            <input type="number" name="duration" required min="1" value="60">
                        </div>

                        <div class="form-group">
                            <label>Local</label>
                            <input type="text" name="location" placeholder="Sala, auditório, online...">
                        </div>

                        <div class="form-group">
                            <label>Professor responsável</label>
                            <input type="text" name="professor" placeholder="Nome do professor">
                        </div>

                        <div class="form-group">
                            <label>Alunos integrados (separe por vírgula ou quebra de linha)</label>
                            <textarea name="students" placeholder="Aluno A, Aluno B"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Matéria</label>
                            <input type="text" name="subject" placeholder="Ex: Matemática">
                        </div>

                        <div class="form-actions">
                            <button class="btn-primary" type="submit">Criar evento</button>
                            <a class="btn-secondary" href="agenda.php">Limpar</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
