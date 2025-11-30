<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$gid		= cegahInject($_POST["gid"]);
	$status		= cegahInject($_POST["status"]);
	$group_user	= cegahInject($_POST["group_user"]);
	$sqlgrupuser="select * from tb_grupuser where id='".$group_user."'";
	$qrygrupuser=mysql_query($sqlgrupuser);
	$grupuser = mysql_fetch_array($qrygrupuser);
	
	if($status=="uncheckall"){
	$sqlmenu = "DELETE FROM tb_autorisasi where grupuser='". $grupuser['grupuser']."'";
	mysql_query($sqlmenu);
	}
	
	if($status=="enableGroupmenu"){
		// hapus semua menu menu yang ada di groupmenu 
		$csql0="delete from tb_autorisasi where id='".$gid."' AND grupuser='".$grupuser['grupuser']."'";
		$qrysql0=mysql_query($csql0);
		// select dulu menu yang ada di groupmenu per user tersebut
		$csql1="select * from tb_menu where idgroup='".$gid."'";
		$qrysql1=mysql_query($csql1);
		// Insert semua yang ada di group menu
				
		while($rowallmenu = mysql_fetch_array($qrysql1)){
			$sqlmenu = "INSERT INTO tb_autorisasi(grupuser, idmenu) VALUES ('".$grupuser['grupuser']."','".$rowallmenu['id']."')";
			mysql_query($sqlmenu);
		}
	}
	

	if($status=="disableGroupmenu"){
		$csql="select A.id as aid, B.id as bid from tb_autorisasi A INNER JOIN tb_menu B ON A.idmenu = B.id Where B.idgroup='".$gid."'";
		$qry=mysql_query($csql);
		while($rowsql=mysql_fetch_array($qry)){
			$csql0="delete from tb_autorisasi where idmenu='".$rowsql['bid']."' AND grupuser='".$grupuser['grupuser']."'";
			$qrysql0=mysql_query($csql0);
		}
		// hapus semua menu menu yang ada di groupmenu 
		// select dulu menu yang ada di groupmenu per user tersebut
	}

	if($status=="checkall"){
	$sqlmenu = "DELETE FROM tb_autorisasi where grupuser='". $grupuser['grupuser']."'";
	mysql_query($sqlmenu);
	
	$sqlallmenu="select * from tb_menu";
	$qryallmenu=mysql_query($sqlallmenu);
	
	while($rowallmenu = mysql_fetch_array($qryallmenu)){
		$sqlmenu = "INSERT INTO tb_autorisasi(grupuser, idmenu) VALUES ('".$grupuser['grupuser']."','".$rowallmenu['id']."')";
		mysql_query($sqlmenu);
	}
	}
	
?>
