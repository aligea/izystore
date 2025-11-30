<?php
	include("koneksi/koneksi.php");
	include("class/module.php");
	
	echo(write_table_to_sql("tb_detailtrans"));
?>