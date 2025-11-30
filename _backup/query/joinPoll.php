<?php
	session_start();
	include("../Connections/dbconn.php");
	
	if(session_id() == $_POST["session"]){
		$sql = "INSERT INTO tb_pollresult(ipaddress, idpoll, idpilihan) VALUES('" . $_SERVER['REMOTE_ADDR'] . "', '" . $_POST["idPoll"] . "', '" . $_POST["idPilihan"] . "')";
		echo($sql);
		mysql_query($sql);
		
		$sql2 = "UPDATE tb_option SET jumlah = jumlah + 1 WHERE id = " . $_POST["idPilihan"];
		mysql_query($sql2);
		
		
	}
	else
		echo("mau nge hack... pake sutranya dulu donk...");
?>