<?php
require_once __DIR__ . '/tcpdf/tcpdf.php'; // Biblioteca TCPDF

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

// Caminhos e fontes
$templatePath = __DIR__ . '/modelo/modelo.png';
$fontsDir = __DIR__ . '/fonts';
$regularFont = $fontsDir . '/OpenSans-Regular.ttf';
$scriptFont = $fontsDir . '/GreatVibes-Regular.ttf';

function gerarCertificado($data) {
    global $templatePath, $regularFont, $scriptFont;

    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetPrintHeader(false);
    $pdf->SetPrintFooter(false);
    $pdf->SetAutoPageBreak(false);
    $pdf->AddPage();

    // Imagem de fundo
    list($imgW, $imgH) = getimagesize($templatePath);
    $pageW = $pdf->getPageWidth();
    $pageH = $pdf->getPageHeight();
    $pdf->Image($templatePath, 0, 0, $pageW, $pageH, '', '', '', false, 300, '', false, false, 0);

    // Fontes
    $fontRegularName = 'helvetica';
    $fontScriptName = 'times';

    // Dados
    $nome = $data['nome'] ?? 'Participante Exemplo';
    $palestra = $data['palestra'] ?? 'Palestra Exemplo';
    $curso = $data['curso'] ?? 'Técnico em Enfermagem';
    $carga = $data['carga'] ?? '01:30 (uma hora e meia)';
    $cidade_data = $data['cidade_data'] ?? 'Rio de Janeiro, data.';

    // Posições
    $posNomeY = 90;
    $posNomeX = 10;
    $posNomeWidth = $pageW - 20;

    $posTextoY = 110;
    $posTextoX = 12;
    $posTextoWidth = $pageW - 24;

    $posCidadeY = 150;
    $posCidadeX = $pageW - 80;

    // Nome centralizado
    $pdf->SetFont($fontScriptName, '', 48);
    $pdf->SetXY($posNomeX, $posNomeY);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->MultiCell($posNomeWidth, 0, $nome, 0, 'C', false);

    // Texto explicativo
    $pdf->SetFont($fontRegularName, '', 14);
    $texto = sprintf('Assistiu à palestra "%s", voltada aos alunos do curso %s, realizada com carga horária de %s.', $palestra, $curso, $carga);
    $pdf->SetXY($posTextoX, $posTextoY);
    $pdf->MultiCell($posTextoWidth, 0, $texto, 0, 'J', false);

    // Cidade e data
    $pdf->SetFont($fontRegularName, '', 14);
    $pdf->SetXY($posCidadeX, $posCidadeY);
    $pdf->MultiCell(70, 0, $cidade_data, 0, 'L', false);

    $filename = 'certificado_' . preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', mb_strtolower($nome))) . '.pdf';
    $pdf->Output($filename, 'D');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    gerarCertificado($_POST);
    exit;
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LADIR - Gerador de Certificados</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #f7f8fa, #eef1f6);
            margin: 0;
            padding: 0;
            color: #222;
        }

        header {
            background: linear-gradient(90deg, #0b2c61, #7b0a0a);
            color: white;
            padding: 20px;
            text-align: center;
        }

        header img {
            width: 70px;
            vertical-align: middle;
            border-radius: 50%;
            background: white;
            padding: 5px;
            margin-right: 10px;
        }

        header h1 {
            display: inline-block;
            font-size: 26px;
            letter-spacing: 1px;
            margin: 0;
            vertical-align: middle;
        }

        main {
            max-width: 900px;
            background: white;
            margin: 50px auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 40px 50px;
        }

        h2 {
            color: #0b2c61;
            text-align: center;
            margin-bottom: 30px;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #0b2c61;
            outline: none;
            box-shadow: 0 0 5px rgba(11,44,97,0.3);
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .row > div {
            flex: 1;
            min-width: 250px;
        }

        button {
            background: #0b2c61;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 25px;
            display: block;
            width: 100%;
            transition: 0.3s;
            font-weight: 600;
        }

        button:hover {
            background: #7b0a0a;
            transform: scale(1.03);
        }

        footer {
            background: #0b2c61;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
            font-size: 14px;
        }

        footer a {
            color: #ffd700;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 700px) {
            main {
                margin: 30px 15px;
                padding: 25px;
            }

            header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<header>
    <img src="imagens/ladir1.png" alt="Logo LADIR">
    <h1>Gerador de Certificados LADIR</h1>
</header>

<main>
    <h2>Preencha os Dados para Gerar o Certificado</h2>

    <form method="post">
        <label>Nome Completo:</label>
        <input type="text" name="nome" placeholder="Digite o nome do participante" required>

        <label>Título da Palestra:</label>
        <input type="text" name="palestra" placeholder="Ex: Ética e Responsabilidade Social" required>

        <label>Curso:</label>
        <input type="text" name="curso" placeholder="Ex: Técnico em Enfermagem" required>

        <div class="row">
            <div>
                <label>Carga Horária:</label>
                <input type="text" name="carga" placeholder="Ex: 01:30 (uma hora e meia)">
            </div>
            <div>
                <label>Cidade e Data:</label>
                <input type="text" name="cidade_data" placeholder="Ex: Rio de Janeiro, 05 de Novembro de 2025">
            </div>
        </div>

        <button type="submit">🎓 Gerar Certificado</button>
    </form>
</main>

<footer>
    &copy; <?= date('Y') ?> LADIR - Liga Acadêmica de Direito | Universidade Castelo Branco<br>
    Desenvolvido por <a href="#">Antônio Victor</a>
</footer>

</body>
</html>
