<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		 		= cegahInject($_POST["id"]);
  $category 		= cegahInject($_POST["category"]);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $path		 		= cegahInject($_POST["path"]);
  $tanggal	 		= date("Y-m-d");

	$sql_cek = "select * from tb_catproducts where name = '".$namaCat."' and parent_id='".$idParent."'";
	$qry_cek = mysql_query($sql_cek);
	$hasil_cek = mysql_num_rows($qry_cek);
	
	if($hasil_cek == 0){

	if($_POST["method"] == 2){
		$sql = "UPDATE tb_catproducts SET name = '" . $category . "' WHERE id=" . $id;
	}
	else{
  		$sql="UPDATE tb_catproducts SET name='".$category."', images='".$namafile."', description='".$keterangan."', status='".$status."', tanggal='".$tanggal."' WHERE id='".$id."'"; 
  }
  $qry = mysql_query($sql) or die(mysql_error());  
  }else {
  	echo "sama";
  }
?>

