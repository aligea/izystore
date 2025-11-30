<?php
  session_start();
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $pulsa	 		= cegahInject($_POST["pulsa"]);
  $tanggal	 		= yyyymmdd($_POST['tanggal']);
  $tanggal1 		= yyyymmdd($_POST['tanggal1']);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));

  $getrecord = "SELECT * FROM tb_nomorcantik where tgl_expired='".$tanggal."' AND user='".$_SESSION['session_emailAdmin']."'";
  $queryrecord = mysql_query($getrecord);
  $jumlahrecord = mysql_num_rows($queryrecord);

  if($jumlahrecord > 0){
  $updateSQL = "UPDATE tb_nomorcantik SET isi_pulsa = '".$pulsa."', tgl_expired='".$tanggal1."' WHERE tgl_expired='".$tanggal."' AND user='".$_SESSION['session_emailAdmin']."'"; 
  $Result1 = mysql_query($updateSQL) or die(mysql_error());
 
  $insertlog = "INSERT INTO tb_logexpired(pulsa,tgl_expired, tgl_expired1, keterangan, updatedby) VALUES('$pulsa', '$tanggal', '$tanggal1', '$keterangan','".$_SESSION['session_emailAdmin']."')";
  $result2 = mysql_query($insertlog);
  echo "updated";
  }else{
  echo "noupdated";
  }
?>
