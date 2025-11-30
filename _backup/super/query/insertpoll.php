<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $pertanyaan 		= cegahInject($_POST["pertanyaan"]);

	if(mysql_num_rows(mysql_query("SELECT * FROM tb_poll")) == 0)
	  $sql="INSERT INTO tb_poll(question, status) VALUES('$pertanyaan', 'Y')"; 
	else
		$sql="INSERT INTO tb_poll(question, status) VALUES('$pertanyaan', 'N')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  for($i=1; $i<=5; $i++){
  	if($_POST["opt" . $i] != ""){
		$sql_option	= "INSERT INTO tb_option(idpoll, pilihan, jumlah, warna) values(
							(SELECT MAX(id) FROM tb_poll),
							'" . $_POST["opt" . $i] . "',
							0,
							'" . $_POST["warna" . $i] . "'
						)";
		mysql_query($sql_option);
		echo($sql_option);
	}
  }
  
?>
