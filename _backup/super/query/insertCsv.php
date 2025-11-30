<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama				= cegahInject($_POST["nama"]);
  $tabel			= cegahInject($_POST["tabel"]);
  $sql="INSERT INTO tb_csv(nama_template,nama_tabel) VALUES('$nama','$tabel')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  $sqlcsv = "select * from tb_csv order by id desc limit 0,1 ";  
  $qrycsv = mysql_query($sqlcsv);
  $row    = mysql_fetch_array($qrycsv);
  $idcsv = $row['id'];
  echo $idcsv;

  $sqlfield		 ="select * from $tabel";
  $qryfield		 =mysql_query($sqlfield);
	$a = 1;
  while($rowfield=mysql_fetch_field($qryfield)){
	$kolom = $rowfield->name;
	$sqldetcsv 		= "insert into tb_detailcsv (kolom,csvid,urutan,status) values ('$kolom','$idcsv','$a','1')";
	$qrydetcsv		= mysql_query($sqldetcsv);
	$a++;
	}
?>
