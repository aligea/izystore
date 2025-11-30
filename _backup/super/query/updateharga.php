<?php
  session_start();
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $lokasi			= cegahInject($_POST["lokasi"]);
  $keterangan		= cegahInject($_POST["keterangan"]);
  $namafile 		= cegahInject($_POST["namafile"]);
  $tgl_upload 		= date("Y-m-d");
//  $user			= $_SESSION['session_emailAdmin']; 

  $sql="INSERT INTO tb_uploadfile(namafile,tgl_upload,lokasi) VALUES('$namafile','$tgl_upload', '$lokasi')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  
//	$deleteSQL = "truncate table tb_nomorcantik";
//	$prosesDel = mysql_query($deleteSQL);
	
			$fr = fopen("../data/".$namafile,"r");
			$total_baris = 0;
			$nUpdate = 0;
			$nInsert = 0;
			
			while ($fline = fgets($fr,4096)) {
				$array_string=explode(",",$fline);
				$nomor = rtrim($array_string[0]) ;  // nomor
				$harga = rtrim($array_string[1])*1000; // harga
				$lokasi = rtrim($array_string[2]); // harga
				
				$nospasi1=explode(" ",$nomor);
				$nospasi2=implode("",$nospasi1);
			//	echo $nomor . ", " .$harga.", " . $kartu.", " . $kota."<br>";
				
				if($lokasi=="S"){
				$user="sunplaza";
					}else{
				$user="jumhana";
				}
				if($nomor != ""){
				$insertSQL = "UPDATE tb_nomorcantik SET nomor='".$nomor."',user='".$user."', harga='".$harga."', lokasi='".$lokasi."' where nomor1='".$nospasi2."'";
				$prosesIns = mysql_query($insertSQL) or die(mysql_error());
				}
				}Додk
?>