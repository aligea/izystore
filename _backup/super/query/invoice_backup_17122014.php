<?php
session_start();
require("../koneksi/koneksi.php");
require("../class/module.php");

require_once('../class/cetak/config/lang/eng.php');
require_once('../class/cetak/tcpdf.php');

$id	= $_GET['id'];

$sql="select * from tb_setting where id='1'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

$sqlfak="select A.id, A.nofak, A.total, A.tanggal, A.grandtotal, A.ongkir, A.atas_nama, A.alamat AS alamat_baru, A.kodepos AS kodepos_baru, A.kota, A.telepon, B.email, B.nama, B.kodepos, B.alamat, B.hp 
from tb_headtrans A INNER JOIN tb_customer B ON A.email=B.email 
where A.id='".cegahInject($_GET['id'])."'
";
$qryfak=mysql_query($sqlfak);
$rowfak=mysql_fetch_array($qryfak);


class MYPDF extends TCPDF {

	//Page header
	public function Header() {
	}

	// Page footer
	public function Footer() {
		// Position at 15 mm from bottom
		$this->SetY(-15);
		// Set font
		$this->SetFont('helvetica', '', 8);
		// Page number
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
	}
}


// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Nicola Asuni');
$pdf->SetTitle('TCPDF Example 051');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(0);
$pdf->SetFooterMargin(0);
$pdf->setLanguageArray($l);


$pdf->AddPage();

$pdf->SetFont('courier', '', 20);
//$img_file = '../../images/logo.jpg';
//$pdf->Image($img_file, $x=18, $y=5, $w=50, $h=18, $type='', $link='', $align='', $resize=true, $dpi=150, $palign='', $ismask=false, $imgmask=false, $border=0); 

$pdf->SetY(35);
$pdf->SetX(19.3);
$pdf->SetFont('courier', '', 8);

$html = <<<EOT
<table cellpadding="0" cellspacing="0" style="line-height:1pt;">
<tr valign="top">
<td></td>
</tr>
</table>
EOT;
$pdf->writeHTML($html, true, false, true, false, '');
//---------------------------------------------------

$pdf->SetY(28);
$pdf->SetX(19.3);
$pdf->SetFont('courier', '', 8);

$tanggalfaktur=ddmmyyyy($rowfak['tanggal']);

$html = <<<EOT
<table width="5.71in" cellpadding="0" cellspacing="0" style="font-size:10pt; color:#000; line-height:1pt; font-weight:bold;">
<tr>
<td colspan="2">
<strong>$row[nama]</strong><br />
<span style="font-size:9pt;">$row[alamat]</span>
</td>
</tr>
<tr>
<td></td><td></td>
</tr>
<tr valign="top">
<td width="16%">
<span style="font-size:9pt;">No. Faktur</span><br />
<span style="font-size:9pt;">Tanggal</span><br />
</td>

<td width="80%">
<span style="font-size:9pt;">: $rowfak[nofak]</span><br />
<span style="font-size:9pt;">: $tanggalfaktur</span><br />
</td>

</tr>
</table>
EOT;
$pdf->writeHTML($html, true, false, true, false, '');
//---------------------------------------------------

$pdf->SetY(27);
$pdf->SetX(110);
$pdf->SetFont('courier', '', 8);

$html = "
<table width=\"3in\" cellpadding=\"0\" cellspacing=\"0\" style=\"font-size:10pt; color:#000; line-height:1pt; font-weight:bold;\">
<tr valign=\"top\">
<td width=\"100%\" align=\"right\">
<span style=\"font-size:8pt;\">Kepada Yth: </span> <br / >
$rowfak[atas_nama] <br />
$rowfak[alamat_baru] <br />
$rowfak[kota] 
$rowfak[kodepos_baru]
</td>
</tr>
<tr>
<td colspan=\"2\" align=\"right\">
</td>
</tr>
</table>
";
$pdf->writeHTML($html, true, false, true, false, '');
//---------------------------------------------------

$pdf->SetY(50);
$pdf->SetX(19.3);
$pdf->SetFont('courier', '', 8);

$html = <<<EOT
<table width="6.57in" cellpadding="3" cellspacing="0" border="1" style="font-size:10pt; color:#000; line-height:1pt; font-weight:bold; z-index:99999;">
<tr valign="top">
<td width="5%" style="background-color:#ccc"><span style="font-size:8pt;">NO.</span></td>
<td width="35%" style="background-color:#ccc"><span style="font-size:8pt;">NAMA PRODUK</span></td>
<td width="10%" style="background-color:#ccc"><span style="font-size:8pt;">QTY</span></td>
<td width="10%" style="background-color:#ccc"><span style="font-size:8pt;">WARNA</span></td>
<td width="10%" style="background-color:#ccc"><span style="font-size:8pt;">UKURAN</span></td>
<td width="25%" style="background-color:#ccc"><span style="font-size:8pt;">HARGA</span></td>
<td width="25%" style="background-color:#ccc"><span style="font-size:8pt;">TOTAL</span></td>
</tr>
EOT;

$no=1;
/*
$sqlfaktur="SELECT A.nofak, A.tanggal, B.barang, C.name, B.qty, C.price, B.qty * C.price AS subtotal
FROM tb_headtrans A
INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
INNER JOIN tb_products C ON B.barang = C.id where A.nofak='".$rowfak['nofak']."'";
*/
$nofak = $rowfak['nofak'];
$sqlfaktur = "SELECT A.*, B.name as product_name, B.images 
FROM tb_detailtrans A INNER JOIN tb_products B ON A.barang = B.id
WHERE A.nofak = '$nofak' 
ORDER BY B.name ASC";
$qryfaktur=mysql_query($sqlfaktur);

while($rowfaktur=mysql_fetch_array($qryfaktur)){
$subtotal= number_format($rowfaktur["subtotal"]);
$harga = number_format($rowfaktur['price']); 
$info = json_decode($rowfaktur['info'], true);
$warna = $info['color'];
$ukuran = $info['size'];

$html .= <<<EOT
<tr>
<td width="5%"><span style="font-size:8pt;">$no</span></td>
<td width="35%"><span style="font-size:8pt;">$rowfaktur[product_name]</span></td>
<td width="10%"><span style="font-size:8pt;">$rowfaktur[qty]</span></td>
<td width="10%"><span style="font-size:8pt;">$warna</span></td>
<td width="10%"><span style="font-size:8pt;">$ukuran</span></td>
<td width="25%" style="text-align:right;"><span style="font-size:8pt;">RP. $harga </span></td>
<td width="25%" style="text-align:right;"><span style="font-size:8pt;">RP. $subtotal</span></td>
</tr>
EOT;
$no++;
}

$html .= <<<EOT
</table>
EOT;
$pdf->writeHTML($html, true, false, true, false, '');
//---------------------------------------------------

$setAwal = 55;
$enter = $no * 5;
$pdf->SetY($setAwal + $enter);
$pdf->SetX(19.3);
$pdf->SetFont('courier', '', 8);

$total = number_format($rowfak['total']);
$grandtotal = number_format($rowfak['grandtotal']);
$ongkir = number_format($rowfak['ongkir']);

$html = <<<EOT
<table width="6.57in" cellpadding="3" cellspacing="0" border="1" style="font-size:10pt; color:#000; line-height:1pt; font-weight:bold; z-index:99999;">

<tr valign="top">
<td width="75%" align="center"><span style="font-size:8pt; font-weight:bold">SUBTOTAL</span></td>
<td width="25%" style="text-align:right;"><span style="font-size:8pt;">RP. $total</span></td>
</tr>

<tr valign="top">
<td width="75%" align="center"><span style="font-size:8pt; font-weight:900">ONGKOS KIRIM</span></td>
<td width="25%" style="text-align:right;"><span style="font-size:8pt;">RP. $ongkir</span></td>
</tr>


<tr valign="top">
<td width="75%" align="center"><span style="font-size:8pt; font-weight:900">GRAND TOTAL</span></td>
<td width="25%" style="text-align:right;"><span style="font-size:8pt;">RP. $grandtotal</span></td>
</tr>

</table>
EOT;
$pdf->writeHTML($html, true, false, true, false, '');
//---------------------------------------------------

$ujung = $setAwal + $enter;
$ujung = $ujung + (20);
$pdf->SetY($ujung);
$pdf->SetX(20);
$pdf->SetFont('courier', '', 8);
$tanggal = date("d-m-Y");
$html = <<<EOT
<table>
<tr>
<td style="font-size:18px;">
Printed Date : $tanggal
</td>
</tr>
</table>
EOT;
$pdf->writeHTML($html, true, false, true, false, '');


$pdf->SetY(100);
$pdf->SetX(20);
$pdf->SetFont('courier', '', 8);
$signed = $_SESSION["session_namaAdmin"];

$html = <<<EOD
<table >
<tr>
<td style="font-size:18px;">

</td>
</tr>
</table>
EOD;
$pdf->writeHTML($html, true, false, true, false, '');


//---------------------------------------------------



$pdf->AddPage();
$pdf->Output('example_051.pdf', 'I');