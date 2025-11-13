<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verifique se as chaves estão definidas antes de acessá-las
	$nome = isset($_POST['nome']) ? $_POST['nome'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $senha = isset($_POST['senha']) ? password_hash($_POST['senha'], PASSWORD_DEFAULT) : null;
    $matricula = isset($_POST['matricula']) ? $_POST['matricula'] : null;
	$periodo = isset($_POST['periodo']) ? $_POST['periodo'] : null;

    // Verificar se o usuário já existe
    $stmt = $pdo->prepare("SELECT * FROM cadastro WHERE email = ? OR matricula = ?");
    $stmt->execute([$email, $matricula]);

    if ($stmt->rowCount() > 0) {
        echo "Usuário já cadastrado.";
    } else {
        // Inserir o novo usuário
        $stmt = $pdo->prepare("INSERT INTO cadastro (nome, email, senha, matricula, periodo) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nome, $email, $senha, $matricula, $periodo])) {
            echo "Usuário cadastrado com sucesso!";
        } else {
            echo "Erro ao cadastrar o usuário.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
		<link rel="icon" type="image/x-icon" href="imagens/ladir.png">
    <title>Cadastro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f4ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .logo-space {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-space img {
            max-width: 200px;
            height: auto;
        }

        form {
            background-color: white;
            border: 2px solid #004080;
            border-radius: 10px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            width: 100%;
            margin-bottom: 15px;
        }

        input[type="submit"] {
            background-color: #d40000;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #a30000;
        }

        @media (max-width: 500px) {
            form {
                padding: 20px;
            }

            input[type="submit"] {
                font-size: 0.9rem;
                padding: 10px;
            }
        }

        .msg {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
	<link rel="icon" type="image" href="https://www.posgraduacaocastelobranco.com.br/assets/CasteloBranco/img/ucb-logo-share.jpg">
</head>
<body>

<div class="logo-space">
    <!-- Espaço reservado para a logo -->
    <img src="https://www.posgraduacaocastelobranco.com.br/assets/CasteloBranco/img/ucb-logo-share.jpg" alt="Logo"> 
</div>

<?php if (!empty($mensagem)): ?>
    <div class="msg" style="color: <?php echo $msgCor; ?>;">
        <?php echo $mensagem; ?>
    </div>
<?php endif; ?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    Matrícula: <input type="text" name="matricula" required><br>
    Período: <input type="text" name="periodo" required><br>
    <input type="submit" value="Registrar">
</form>
<form>
<center>
<p>Feito por: <a href="https://api.whatsapp.com/send?phone=5521981681275">Antônio Victor</p>
</center>
</form>
</body>
</html>