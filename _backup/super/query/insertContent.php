<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $content	 		= $_POST["content"];
  $judul	 		= cegahInject(urldecode($_POST["judul"]));
  $status	 		= cegahInject($_POST["status"]);
  $image1	 		= cegahInject($_POST["image1"]);
  $ori		 		= cegahInject($_POST["ori"]);
  $path		 		= cegahInject($_POST["path"]);
  $inputDate 		= yyyymmdd($_POST['inputDate']);
  $inputwaktu 		= date("H:i:s");
  $simple	 		= cegahInject($_POST['simple']);
  $tag				= cegahInject($_POST['tag']);
  $title			= cegahInject($_POST['title']);
  $keyword			= cegahInject($_POST['keyword']);
  $metadesc			= cegahInject($_POST['metadesc']);

  $insertSQL = "INSERT INTO tb_content(simple,name,description,tanggal, waktu,images, images_large, tag, title, keyword, metadesc, status) VALUES  ('".$simple."','".$judul."', '".$content."', '".$inputDate."','".$inputwaktu."','".$image1."','".$ori."', '" . $tag . "', '" . $title . "', '" . $keyword . "', '" . $metadesc . "', '" . $status . "')";
  $Result1 = mysql_query($insertSQL) or die(mysql_error());
  $insertSQL2 = "INSERT INTO tb_content_catcontent(category_id, product_id) VALUES ('".$path."', (SELECT MAX(id) FROM tb_content))";
  echo($insertSQL2);
  $result2 = mysql_query($insertSQL2) or die(mysql_error()); 
  echo $insertSQL;
?>
