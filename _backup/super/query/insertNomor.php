<?php
  session_start();
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $keterangan		= cegahInject($_POST["keterangan"]);
  $namafile 		= cegahInject($_POST["namafile"]);
  $tgl_upload 		= date("Y-m-d");
//  $user			= $_SESSION['session_emailAdmin']; 

  $sql="INSERT INTO tb_uploadfile(namafile,tgl_upload) VALUES('$namafile','$tgl_upload')"; 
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
				$kartu = rtrim($array_string[2]); // kartu
				$kota  = ltrim(rtrim(strtoupper($array_string[3])));				
				$keterangan= ltrim(rtrim(strtoupper($array_string[4]))); // 
/*				$kota= ltrim(rtrim(strtoupper($array_string[3]))); // kota
				$iccid = rtrim($array_string[4]); // kartu
				$pulsa = rtrim($array_string[5])*1000; // kartu
				$tgl_beli = yyyymmdd(rtrim($array_string[6])); // kartu
				$tgl_expired = yyyymmdd(rtrim($array_string[7])); // kartu
				$status = rtrim($array_string[8]); // kartu
				$lokasi= rtrim($array_string[10]); // kartu
				$tgl_jual= yyyymmdd(rtrim($array_string[11])); // kartu
				if($lokasi=="S"){
				$user="sunplaza";
				$lokasi = "S";
					}else{
				$user="jumhana";
				$lokasi = "J";
				}
*/				
				$nospasi1=explode(" ",$nomor);
				$nospasi2=implode("",$nospasi1);
			//	echo $nomor . ", " .$harga.", " . $kartu.", " . $kota."<br>";
				
				if($nomor != ""){
				/*$insertSQL = "INSERT INTO tb_nomorcantik (nomor, harga, kota, kartu, user,keterangan,nomor1,tgl_jual,tgl_upload,namafile,lokasi,tgl_beli,tgl_expired,iccid,pulsa,status) VALUES 
														('$nomor', '$harga', '$kota','$kartu', '$user','$keterangan','$nospasi2','$tgl_jual','$tgl_upload','$namafile','$lokasi','$tgl_beli','$tgl_expired','$iccid','$pulsa','$status')";
				*/
				
				$insertSQL = "INSERT INTO tb_nomorcantik (nomor, harga, kota, kartu, user, keterangan, nomor1, tgl_upload, namafile) VALUES 
							('$nomor', '$harga', '$kota','$kartu', '$user','$keterangan','$nospasi2','$tgl_upload','$namafile')";
								
				$prosesIns = mysql_query($insertSQL) or die(mysql_error());
				}
				}
	

?>