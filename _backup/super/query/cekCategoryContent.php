<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$cat		= $_POST['cat'];
	$parent		= $_POST['parent'];
	
	$sql_cek = "select * from tb_catcontent where name = '".$cat."' and parent_id='".$parent."'";
	$qry_cek = mysql_query($sql_cek);
	$hasil_cek = mysql_num_rows($qry_cek);
	
	if($hasil_cek > 0){
	echo "sama";
	}

?>