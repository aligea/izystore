<?php
	include("../koneksi/koneksi.php");
	
	$haveRelation = $_POST["haveRelation"];
	if($haveRelation == true){
		$table = $_POST["table"];
		$tableRelasi = $_POST["tableRelasi"];
		$foreignKey = $_POST["foreignKey"];
		
		$id = $_POST["id"];
		$sql = "DELETE FROM " . $table . " WHERE id = " . $id;
		mysql_query($sql);
		$sql1 = "DELETE FROM " . $tableRelasi . " WHERE " . $foreignKey . " = " . $id;
		mysql_query($sql1);
	}
	else{
		$table = $_POST["table"];
		$id = $_POST["id"];
		$sql = "DELETE FROM " . $table . " WHERE id = " . $id;
		mysql_query($sql);
	}
?>