<?php

include "../Connections/dbconn.php";
include "../class/module.php";
  
  
  // Ambil variabel pada $_POST
  $nama				= $_POST["nama"];
  $email			= $_POST["email"];
  $invoice			= $_POST["invoice"];
  $jlh				= $_POST["jlh"];
  $tgl				= date("Y-m-d");
  $bank				= $_POST["bank"];
  $ket				= $_POST["ket"];
  
  $sql="INSERT INTO tb_confirm (email, name, bank, inv_no, tanggal, total, keterangan) VALUES ('".$email."','".$nama."','".$bank."','".$invoice."','".$tgl."','".$jlh."','".$ket."')"; 
  $qry = mysql_query($sql) or die(mysql_error());




$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Reply-To: ".$row_setting['email']." <".$row_setting['email'].">\r\n"; 
$headers .= "Return-Path: Utama Laundry <".$row_setting['email'].">\r\n"; 
$headers .= 'From: <'.$row_setting['email'].'>' . "\r\n";


$sql_setting="select * from tb_setting where id='1'";
$qry_setting=mysql_query($sql_setting);
$row_setting=mysql_fetch_array($qry_setting);
$to=$row_setting['email'];
$subject="Konfirmasi pembayaran dari ".$nama;

$message='
<p><b>Nama</b> : '. $nama .'</p>
<p><b>Email</b> : '. $email.'</p>
<p><b>Invoice</b> : '. $_POST["invoice"].'</p>
<p><b>Tanggal</b> : '. date("Y-m-d").'</p>
<p><b>Bank</b> : '. $_POST["bank"].'</p>
<p><b>Jumlah</b> : Rp '. rupiah($_POST["jlh"]).'</p>
<p><b>Keterangan</b> : <br />'. $_POST["ket"].'</p>
';

mail($to, $subject, $message, $headers);
   
?>
