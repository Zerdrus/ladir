<?php
session_start();
require 'db.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario_nome'];

// 🔹 Consulta para listar os próximos 3 eventos da agenda
try {
    $stmt = $pdo->prepare("
        SELECT title, start_datetime, location, professor, subject
        FROM events
        WHERE start_datetime >= NOW()
        ORDER BY start_datetime ASC
        LIMIT 3
    ");
    $stmt->execute();
    $proximosEventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $proximosEventos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
	<link rel="icon" type="image/x-icon" href="imagens/ladir1.png">
    <title>LADIR - Painel do Usuário</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: #f0f4ff; overflow-x: hidden; }

        /* Menu lateral */
        .sidebar {
            width: 250px;
            background-color: #041e38;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .sidebar h2 { font-size: 1.5rem; text-align: center; margin-bottom: 30px; }

        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #d40000;
            transform: scale(1.03);
        }

        .logout { text-align: center; margin-top: 30px; }
        .logout a { color: #ffdddd; text-decoration: none; font-weight: bold; }

        /* Área principal */
        .content {
            flex: 1;
            padding: 30px;
            position: relative;
        }

        .content h1 { color: #004080; margin-bottom: 10px; }

        /* iframe para seções externas */
        iframe {
            width: 100%;
            height: 100vh;
            border: 1px solid #004080;
            border-radius: 10px;
            background-color: white;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            display: none;
        }

        iframe.loaded {
            opacity: 1;
            display: block;
        }

        /* Cards da tela inicial */
        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background-color: white;
            border: 2px solid #004080;
            border-radius: 10px;
            padding: 20px;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 { color: #d40000; margin-bottom: 10px; }
        .card p { color: #333; }

        /* Próximos eventos */
        .eventos-section {
            margin-top: 40px;
        }

        .event-card {
            background-color: white;
            border: 2px solid #004080;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        .event-card h3 {
            color: #d40000;
            margin: 0 0 5px 0;
        }

        .event-card p {
            margin: 4px 0;
            color: #333;
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 0.9rem;
            color: #666;
			margin-top:230px;
        }

        footer a {
            color: #004080;
            text-decoration: none;
            font-weight: bold;
        }

        footer a:hover {
            color: #d40000;
        }
    </style>
</head>
<body>
    <!-- Menu lateral -->
    <div class="sidebar">
        <div>
            <center><img src="imagens/ladir1.png" width="150px" height="150px"></center>
            <h2>LADIR</h2>
            <p>Bem-vindo, <strong><?php echo htmlspecialchars($usuario); ?></strong> 👋</p>
            <hr style="margin: 15px 0; border: 1px solid #ffffff33;">
            <ul>
                <li><a href="#" class="active" onclick="mostrarInicio(this)">🏠 Início</a></li>
                <li><a href="#" onclick="carregarPagina('form.html', this)">📊 NPJ Digital</a></li>
				<li><a href="#" onclick="carregarPagina('teste/admin.php', this)">🚀 Questionário</a></li>
                <li><a href="#" onclick="carregarPagina('agenda.php', this)">📅 Agenda</a></li>
				<li><a href="#" onclick="carregarPagina('geradorcertificado.php', this)">🌐​ Gerador Certificado</a></li>
                <li><a href="#" onclick="carregarPagina('https://www.google.com/', this)">📨 E-mail</a></li>
            </ul>
        </div>
        <div class="logout">
            <a href="logout.php">🚪 Sair</a>
        </div>
    </div>

    <!-- Conteúdo -->
    <div class="content" id="conteudoPrincipal">
        <!-- Conteúdo inicial -->
        <div id="inicio">
            <h1>LADIR</h1>
            <p>Olá <strong><?php echo htmlspecialchars($usuario); ?></strong>, aqui estão suas informações:</p>

           <!-- <div class="card-container">
                <div class="card">
                    <h3>Total de Usuários</h3>
                    <p>58</p>
                </div>
                <div class="card">
                    <h3>Relatórios Pendentes</h3>
                    <p>12</p>
                </div>
                <div class="card">
                    <h3>Mensagens Recebidas</h3>
                    <p>34</p>
                </div>
            </div>

             🔹 Seção de próximos eventos -->
            <div class="eventos-section">
                <h2 style="color: #004080;">📅 Próximos eventos</h2>
                <?php if (empty($proximosEventos)): ?>
                    <p style="color: #666; margin-top:10px;">Nenhum evento futuro cadastrado.</p>
                <?php else: ?>
                    <div class="event-list" style="margin-top: 20px;">
                        <?php foreach ($proximosEventos as $evento): ?>
                            <div class="event-card">
                                <h3><?php echo htmlspecialchars($evento['title']); ?></h3>
                                <p><strong>Data:</strong>
                                    <?php
                                        $data = new DateTime($evento['start_datetime']);
                                        echo $data->format('d/m/Y \à\s H:i');
                                    ?>
                                </p>
                                <?php if (!empty($evento['location'])): ?>
                                    <p><strong>Local:</strong> <?php echo htmlspecialchars($evento['location']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($evento['professor'])): ?>
                                    <p><strong>Professor:</strong> <?php echo htmlspecialchars($evento['professor']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($evento['subject'])): ?>
                                    <p><strong>Matéria:</strong> <?php echo htmlspecialchars($evento['subject']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Botão para abrir agenda completa -->
                <div style="margin-top: 15px;">
                    <button onclick="carregarPagina('agenda.php', document.querySelector('.sidebar a:nth-child(3)'))" style="
                        background-color:#004080; color:white; border:none; padding:10px 20px;
                        border-radius:6px; cursor:pointer; font-size:0.95rem;">
                        🔍 Ver agenda completa
                    </button>
                </div>
            </div>
        </div>

        <!-- Área dinâmica para exibir páginas externas -->
        <iframe id="conteudo"></iframe>

<footer>
    &copy; <?= date('Y') ?> LADIR - Liga Acadêmica de Direito | Universidade Castelo Branco | Feito por: <a href="#">Antônio Victor</a>
</footer>
    </div>

    <script>
        const iframe = document.getElementById('conteudo');
        const inicio = document.getElementById('inicio');

        // Carrega páginas dentro do iframe com fade-in
        function carregarPagina(pagina, elemento) {
            inicio.style.display = 'none';
            iframe.style.display = 'block';
            iframe.classList.remove('loaded');
            iframe.src = pagina;

            document.querySelectorAll('.sidebar a').forEach(link => link.classList.remove('active'));
            if (elemento) elemento.classList.add('active');
        }

        // Retorna ao painel inicial
        function mostrarInicio(elemento) {
            iframe.src = '';
            iframe.style.display = 'none';
            inicio.style.display = 'block';

            document.querySelectorAll('.sidebar a').forEach(link => link.classList.remove('active'));
            elemento.classList.add('active');
        }

        // Animação ao carregar páginas
        iframe.onload = function() {
            iframe.classList.add('loaded');
        };
    </script>
</body>
</html>
