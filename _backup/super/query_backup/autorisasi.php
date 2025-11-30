<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$id	  		= cegahInject($_POST["auth_id"]);
	$m			= cegahInject($_POST["action"]);
	$group_user	= cegahInject($_POST["group_user"]);


	$sqlgrupuser="select * from tb_grupuser where id='".$group_user."'";
	$qrygrupuser=mysql_query($sqlgrupuser);
	$grupuser = mysql_fetch_array($qrygrupuser);
	if($m=="aktif"){
	$sqlmenu = "INSERT INTO tb_autorisasi(grupuser, idmenu) VALUES ('".$grupuser['grupuser']."','".$id."')";
	mysql_query($sqlmenu);
	}elseif($m=="noaktif"){
	$sqlmenu = "DELETE FROM tb_autorisasi where grupuser='". $grupuser['grupuser']."' AND idmenu='".$id."'";
	mysql_query($sqlmenu);
	}
	echo $id;
?>
