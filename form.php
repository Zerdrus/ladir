<?php
require('tcpdf/tcpdf.php'); // Inclua a biblioteca TCPDF

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura os dados do formulário
	$aa = $_POST['aa'];
    $nome = $_POST['nome'];
    $matricula = $_POST['matricula'];
    $resumo = $_POST['resumo'];
    $data = $_POST['data'];
    $professor = $_POST['professor'];
	$filiacao = $_POST['filiacao'];
	$endereco = $_POST['endereco'];
	$cpf = $_POST['cpf'];
	$rg = $_POST['rg'];
	$oe = $_POST['oe'];
	$email = $_POST['email'];
	$profissao = $_POST['profissao'];
	$tel = $_POST['tel'];
	$horario = $_POST['horario'];
	$assistido = $_POST['assistido'];
	$rep = $_POST['rep'];
	$ec = $_POST['ec'];
	$nacionalidade = $_POST['nacionalidade'];
	$periodo = $_POST['periodo'];
	

    // Cria uma nova instância do TCPDF
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);

    // Adicionar a primeira logo
    $pdf->Image('imagens/logo.png', 0, 10, 90); // Ajuste as posições e tamanhos conforme necessário
    // Adicionar a segunda logo
    $pdf->Image('imagens/npj.png', 80, 20, 120); // Ajuste as posições e tamanhos conforme necessário

    // Adiciona o título
    $pdf->Ln(70);
    $pdf->Cell(0, 10, 'NCPJ – NÚCLEO DE CIDADANIA E PRÁTICAS JURÍDICAS', 0, 1, 'C');
    $pdf->Cell(0, 10, 'FICHA DE ATENDIMENTO', 0, 1, 'C');

    // Adiciona os dados
    $pdf->SetFont('helvetica', '', 12);
	$pdf->Cell(0, 10, 'Área de Atuação: ' . $aa, 0, 1);
	$pdf->Cell(0, 10, 'Data: ' . $data, 0, 1);
	$pdf->Cell(0, 10, 'Horário: ' . $horario, 0, 1);
    $pdf->Cell(0, 10, 'Professor: ' . $professor, 0, 1);
	$pdf->Cell(0, 10, 'Assistido: ' . $assistido, 0, 1);
	$pdf->Cell(0, 10, 'Representante: ' . $rep, 0, 1);
	$pdf->Cell(90, 10, 'Nacionalidade: ' . $nacionalidade, 0, 0);
	$pdf->Cell(90, 10, 'Estado Civil: ' . $ec, 0, 1); 
	$pdf->Cell(0, 10, 'Profissão: ' . $profissao, 0, 1);
	$pdf->Cell(0, 10, 'Filiação: ' . $filiacao, 0, 1);
	$pdf->Cell(0, 10, 'Endereço: ' . $endereco, 0, 1);
	$pdf->Cell(70, 10, 'CPF: ' . $cpf, 0, 0);
	$pdf->Cell(70, 10, 'RG: ' . $rg, 0, 0);
	$pdf->Cell(70, 10, 'Órgão Expedidor: ' . $oe, 0, 1);
	$pdf->Cell(0, 10, 'E-Mail: ' . $email, 0, 1);
	$pdf->Cell(0, 10, 'Telefone: ' . $tel, 0, 1);
    $pdf->Cell(0, 10, 'Nome: ' . $nome, 0, 1);
    $pdf->Cell(0, 10, 'Matrícula: ' . $matricula, 0, 1);
    $pdf->Cell(0, 10, 'Período: ' . $periodo, 0, 1);
    

$pdf->Cell(0, 10, 'Campus Realengo', 0, 1, 'C');
$pdf->Cell(0, 0, 'Avenida Santa Cruz, 1631 - Realengo', 0, 1, 'C');
$pdf->Cell(0, 0, 'DESCRIÇÃO DO CASO', 0, 1, 'C');
$pdf->Cell(0, 0, '', 0, 1, 'C');
$pdf->MultiCell(0, 10, '' . $resumo);
    // Gera o PDF e força o download
    $pdf->Output('atendimentonpj.pdf', 'D');
} else {
    echo 'Método de requisição inválido.';
}
