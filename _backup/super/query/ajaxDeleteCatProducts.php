<?php
	include("../koneksi/koneksi.php");
	
	
	$condition = 0;
	
	$sql_check = "SELECT * FROM tb_catproducts WHERE parent_id = " . $_POST["id"];
	$res_check = mysql_query($sql_check);
	if(mysql_num_rows($res_check) > 0)
		$condition++;
		
	$sql_check2 = "SELECT * FROM tb_products_catproducts WHERE category_id = " . $_POST["id"];
	$res_check2 = mysql_query($sql_check2);
	if(mysql_num_rows($res_check2) > 0)
		$condition++;
	
	if($condition == 0){
		mysql_query("DELETE FROM tb_catproducts WHERE id = " . $_POST["id"]);
	}
	echo($condition);
?>