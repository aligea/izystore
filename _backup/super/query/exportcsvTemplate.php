<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_GET['id']);
 // $sql = "select id, name, tanggal from tb_content";
  
  $sqltabel = "select nama_tabel from tb_csv where id='$id'";
  $qrytabel = mysql_query($sqltabel);
  $rowtabel = mysql_fetch_array($qrytabel);
  $tabel = $rowtabel['nama_tabel'];
  
  $sqldetcsv = "select kolom from tb_detailcsv where csvid=$id and status ='1'";
  $qrydetcsv = mysql_query($sqldetcsv);
  $jumlah = mysql_num_rows($qrydetcsv);
  $a = 1;
  while ($rowdetcsv = mysql_fetch_array($qrydetcsv)){
  $kolom = $kolom . $rowdetcsv['kolom'];

  if($a<$jumlah){
  $kolom .= ",";
  }
  
  $a++;

  }
 //echo $kolom ;
  
  $sql = "select $kolom from $tabel";
exportMysqlToCsv($sql);
  
?>
