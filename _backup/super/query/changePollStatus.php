<?php
	include("../koneksi/koneksi.php");
	
	$sql1 = "UPDATE tb_poll SET status = 'N'";
	mysql_query($sql1);
	$sql2 = "UPDATE tb_poll SET status = 'Y' WHERE id = " . $_POST["id"];
	mysql_query($sql2);
?>