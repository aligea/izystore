<?php if(!$_POST) exit('Access is forbidden.'); ?>
<?php
session_start();
error_reporting(0);
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");

include "../Connections/dbconn.php";
include "../class/module.php";

cek_login_customer();

//-- deklarasi variabel umum/get/post
$username = $email = $_SESSION['customer']['username'];
$nofak = $inv_no = cegahInject($_POST['nofak']);
$bank_tujuan = cegahInject($_POST['bank_tujuan']);
$bank = cegahInject($_POST['bank']);
$keterangan = cegahInject($_POST['keterangan']);
$name = cegahInject($_POST['name']);
$no_rekening = cegahInject($_POST['no_rekening']);
$tanggal = cegahInject($_POST['tanggal']);
$tanggal = yyyymmdd($tanggal);
$total = (int)cegahInject($_POST['total']);
$bank_tujuan = cegahInject($_POST['banktujuan']);

//-- ambil data setting
$sql = "SELECT * FROM tb_setting LIMIT 1";
$qry = mysql_query($sql) or die(mysql_error());
$datasetting = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- ambil data headtrans
$sql = "SELECT * FROM tb_headtrans WHERE nofak = '$nofak' AND username = '$username' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_headtrans = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- ambil data customer
$sql = "SELECT * FROM tb_customer WHERE username = '$username' "; 
$qry = mysql_query($sql) or die(mysql_error());
$row_customer = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- update tb_headtrans bank tujuan nya
$sql = "UPDATE tb_headtrans SET bank = '$bank_tujuan' WHERE nofak = '$inv_no' ";
$qry = mysql_query($sql) or die(mysql_error());


//-- insert data ke tb_confirm
$sql = "INSERT INTO tb_confirm 
(bank_tujuan, email, name, bank, inv_no, tanggal, total, keterangan, no_rekening)
VALUES
('$bank_tujuan', '$email', '$name', '$bank', '$inv_no', '$tanggal', '$total', '$keterangan', '$no_rekening')
";
$qry = mysql_query($sql) or die(mysql_error());


//-- kirim notif email ke email pemilik website
$message = "
<h2>Konfirmasi Pembayaran</h2>
<p>
Telah dilakukannya pembayaran untuk invoice : 
<table cellpadding=\"2\" cellspacing=\"2\" border=\"0\">
  <tr>
    <td>No. Invoice</td>
    <td>:</td>
    <td><strong>".$nofak."</strong></td>
  </tr>
  <tr>
    <td>Bank/rekening tujuan</td>
    <td>:</td>
    <td><strong>".$bank_tujuan['nama'].", ".$bank_tujuan['rekening']." a/n ".$bank_tujuan['atas_nama']."</strong></td>
  </tr>
  <tr>
    <td>Username/Email</td>
    <td>:</td>
    <td><strong>".$username."</strong></td>
  </tr>
  <tr>
    <td>Tanggal</td>
    <td>:</td>
    <td><strong>".$tanggal."</strong></td>
  </tr>
  <tr>
    <td>Bank Pengirim</td>
    <td>:</td>
    <td><strong>".$bank."</strong></td>
  </tr>
  <tr>
    <td>Pemilik Rekening</td>
    <td>:</td>
    <td><strong>".$name."</strong></td>
  </tr>
  <tr>
    <td>No.Rekening</td>
    <td>:</td>
    <td><strong>".$no_rekening."</strong></td>
  </tr>
  <tr>
    <td>Jumlah</td>
    <td>:</td>
    <td><strong>Rp. ".number_format($total)."</strong></td>
  </tr>
</table>
</p>
<p>Harap dilakukan pengecekan.</p>
<footer><a target=\"_blank\" href=\"http://".$_SERVER['SERVER_NAME']."\">".$datasetting['nama']."</a></footer>
";  
//kirim_email($datasetting['email'], "Konfirmasi pembayaran", $message, $email);
$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
//$headers .= "Reply-To: $to <$to>\r\n"; 
//$headers .= "Return-Path: $to <$to>\r\n"; 
$headers .= "From: ".$datasetting['nama']. "\r\n";
	
mail($datasetting['email'], $subject, $message, $headers);


echo 'berhasil';  
?>
