<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $nome_cliente = $_POST['nome_cliente'];
    $endereco = $_POST['endereco'];
    $data = $_POST['data'];
    $resumo = $_POST['resumo'];

    $mysqli = new mysqli("localhost", "usuario", "senha", "sistema_cliente");
    if ($mysqli->connect_error) {
        die("Conexão falhou: " . $mysqli->connect_error);
    }

    $stmt = $mysqli->prepare("INSERT INTO clientes (usuario_id, nome, endereco, data, resumo) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $usuario_id, $nome_cliente, $endereco, $data, $resumo);
    $stmt->execute();

    // Geração do PDF
    $pdf_content = "
    Nome do Cliente: $nome_cliente

    Endereço: $endereco

    Data: $data

    Resumo:\n$resumo

    Usuário: " . $_SESSION['usuario_nome'];

    // Criar PDF (certifique-se de que a biblioteca FPDF está instalada)
    require('fpdf.php');
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->MultiCell(0, 10, $pdf_content);
    $pdf->Output('D', 'formulario_cliente.pdf');
    exit();
}
?>

<form method="post">
    Nome do Cliente: <input type="text" name="nome_cliente" required><br>
    Endereço: <input type="text" name="endereco" required><br>
    Data: <input type="date" name="data" required><br>
    Resumo (30 linhas): <textarea name="resumo" rows="30" required></textarea><br>
    <input type="submit" value="Enviar">
</form>