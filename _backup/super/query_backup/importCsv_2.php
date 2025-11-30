<?php
  session_start();
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $keterangan		= cegahInject($_POST["keterangan"]);
  $namafile 		= cegahInject($_POST["namafile"]);
  $tgl_upload 		= date("Y-m-d");
//  $user			= $_SESSION['session_emailAdmin']; 

  $sql="INSERT INTO tb_uploadfile(namafile,tgl_upload) VALUES('$namafile','$tgl_upload')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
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

  
//	$deleteSQL = "truncate table tb_nomorcantik";
//	$prosesDel = mysql_query($deleteSQL);
	
			$fr = fopen("../csv/".$namafile,"r");
			$total_baris = 0;
			$nUpdate = 0;
			$nInsert = 0;
			$r = 0;
			 
  $sqltabel = "select nama_tabel from tb_csv where id='$id'";
  $qrytabel = mysql_query($sqltabel);
  $rowtabel = mysql_fetch_array($qrytabel);
  $tabel = $rowtabel['nama_tabel'];

			while ($fline = fgets($fr,4096)) {
				$array_string=explode(",",$fline);
				$jlhkolom =  count($array_string);
				
				
				$B = 1;
				for($k=0;$k<$jlhkolom;$k++){
				  $varkolom = $varkolom ."'".rtrim($array_string[$k])."'";
				  if($B<$jlhkolom){
				  $varkolom .= ",";
				  }
				$B++;
				}
				$r++;
 		
				$insertSQL = "INSERT INTO $tabel($kolom) VALUES ($varkolom)";
				echo $insertSQL;
				$prosesIns = mysql_query($insertSQL) or die(mysql_error());
			}
	

?>