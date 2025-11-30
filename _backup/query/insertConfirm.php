<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
include "../Connections/dbconn.php";
include "../class/module.php";
  
  // Ambil variabel pada $_POST
  $nama				= $_POST["nama"];
  $email			= $_POST["email"];
  $invoice			= $_POST["invoice"];
  $jlh				= $_POST["jlh"];
  $tgl				= yyyymmdd($_POST["tgl"]);
  $bank				= $_POST["bank"];
  $ket				= $_POST["ket"];
  
  $sql="INSERT INTO tb_confirm (email, name, bank, inv_no, tanggal, total, keterangan) VALUES ('".$email."','".$nama."','".$bank."','".$invoice."','".$tgl."','".$jlh."','".$ket."')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  mysql_query("UPDATE tb_headtrans SET status = 'confirm' WHERE nofak = '" . $invoice . "'");
  $message	= "Konfirmasi pembayaran oleh <strong>" . $nama . "</strong> dengan nomor invoice <strong>" . $invoice . "</strong>";
  echo $message . "\n" . get_setting("email");
  kirim_email(get_setting("email"), "Konfirmasi pembayaran", $message, $email);
 echo $sql;
   
  
?>
