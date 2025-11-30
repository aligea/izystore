<?php
	include("../Connections/dbconn.php");
	$id = $_POST["id"];
	$sql = "SELECT rupiah FROM tb_kurs WHERE id = " . $id;
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
	echo($ds["rupiah"]);
?>