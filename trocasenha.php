<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $nova_senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);

    // Atualizando a senha
    $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
    if ($stmt->execute([$nova_senha, $email])) {
        echo "Senha trocada com sucesso!";
    } else {
        echo "Erro ao trocar a senha.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Troca de senha</title>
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

        .error-msg {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
		<link rel="icon" type="image" href="https://www.posgraduacaocastelobranco.com.br/assets/CasteloBranco/img/ucb-logo-share.jpg">
</head>
<body>
<div class="logo-space">
    <!-- Espaço reservado para a logo -->
    <img src="https://www.posgraduacaocastelobranco.com.br/assets/CasteloBranco/img/ucb-logo-share.jpg" alt="Logo"> 
</div>
<form method="POST">
    Email: <input type="email" name="email" required><br>
    Nova Senha: <input type="password" name="nova_senha" required><br>
    <input type="submit" value="Trocar Senha">
</form>
<form>
<center>
<p>Feito por: <a href="#">Antônio Victor</p>
</center>
</form>
</body>
</html>