<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");

  // Ambil variabel pada $_POST
  $nama  		= cegahInject($_POST["nama"]);
  $alamat		= cegahInject($_POST["alamat"]);
  $email 		= cegahInject($_POST["email"]); 
  $kota			= cegahInject($_POST["kota"]);
  $telpon	 	= cegahInject($_POST["telpon"]);
  $format	 	= cegahInject($_POST["format"]);
  $digit	 	= cegahInject($_POST["digit"]);
  $favico	 	= cegahInject($_POST["favico"]);
  $logo		 	= cegahInject($_POST["logo"]);
  $under	 	= cegahInject($_POST["under"]);
  $temp		 	= cegahInject($_POST["temp"]);
  $ukuran		= cegahInject($_POST["ukuran"]);
  $pengumuman	= cegahInject($_POST["pengumuman"]);
  $quotes		= cegahInject($_POST["quotes"]);
  $offline		= cegahInject($_POST["offline"]);
  $add			= cegahInject($_POST["add"]);
  $metakey		= cegahInject($_POST["metakey"]);
  $metatitle	= cegahInject($_POST["metatitle"]);
  $metadesc		= cegahInject($_POST["metadesc"]);
  $facebook		= cegahInject($_POST["facebook"]);
  $twitter		= cegahInject($_POST["twitter"]);
  $path_user	= cegahInject($_POST["path_user"]);
  $fax	= cegahInject($_POST["fax"]);
  $google_analytics	= mysql_real_escape_string($_POST["google_analytics"]);




  $sql="UPDATE tb_setting SET under='".$under."',maintenance='".$under."', nama='".$nama."', alamat='".$alamat."', email='".$email."', kota='".$kota."', telpon='".$telpon."',  digit='".$digit."', favico='".$favico."',logo='".$logo."',pengumuman='".$pengumuman."',quotes='".$quotes."', setadd='".$add."', metakey='".$metakey."', metatitle='".$metatitle."', metadesc='".$metadesc."', facebook='" . $facebook . "', twitter='" . $twitter . "', path_user='" . $path_user . "', fax='$fax', google_analytics='$google_analytics'  WHERE id='1'"; 
  
  //echo ($sql);
  $qry = mysql_query($sql) or die(mysql_error());
?>
