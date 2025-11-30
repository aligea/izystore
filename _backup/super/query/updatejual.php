<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nomor			= $_POST["nomor"];
  $inputDate 		= yyyymmdd($_POST["inputDate"]);
  $harga 			= $_POST["harga"];
  $keterangan 		= $_POST["keterangan"];

  $sqlcari = "select nomor1, tgl_jual, harga from tb_nomorcantik where nomor1 = '".$nomor."'";
  $qrycari = mysql_query($sqlcari);
  $rowcari = mysql_fetch_array($qrycari);
  $jlhcari = mysql_num_rows($qrycari); 
  if($rowcari['tgl_jual']=="0000-00-00" || $rowcari['tgl_jual']==""){
	  $tanggal=date("d-m-Y");
	  $statusjual = "belumjual";
  }else{
	  $tanggal=yyyymmdd($rowcari['tgl_jual']);
	  $statusjual = "sudahjual";
  }

  if($jlhcari>0 AND $statusjual =="belumjual"){
  echo "{ status: '1',
  		  nomor : '',
  		  harga : '',
		  tgl   : ''}"; 
		  $sql="UPDATE tb_nomorcantik SET tgl_jual='".$inputDate."',status='X', harga='".$harga."', keterangan='".$keterangan."' WHERE nomor1='".$nomor."'"; 
  		  $qry = mysql_query($sql) or die(mysql_error());  
		  
  }elseif($jlhcari>0 AND $statusjual=="sudahjual" ){
  echo "{ status: '2',
   		  nomor : '".$rowcari['nomor1']."',
		  harga : '".$rowcari['harga']."',
		  keterangan : '".$rowcari['keterangan']."',
		  tgl   : '".$tanggal."'}";
  }elseif($jlhcari==0){
  echo "{ status: '0',
		  harga : '".$rowcari['harga']."'}";
  }
?>
