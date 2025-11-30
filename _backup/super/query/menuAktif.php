<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $m			= $_GET["m"];
  $idmenu  		= $_GET["idmenu"];
  $status  		= $_GET["status"];
  $idgrup		= $_GET["idgrup"];
  
$sqlgrupuser="select * from tb_grupuser where id='".$idgrup."'";
$qrygrupuser=mysql_query($sqlgrupuser);
$grupuser = mysql_fetch_array($qrygrupuser);



if($m=="menuAktif"){
		if($status=="on"){
		$sqlmenu = "INSERT INTO tb_autorisasi(grupuser, idmenu, tambah, ubah, hapus, tampil, cetak) VALUES ('".$grupuser['grupuser']."','".$idmenu."','Y','Y','Y','Y','Y')";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "DELETE FROM tb_autorisasi WHERE idmenu='".$idmenu."' AND grupuser='".$grupuser['grupuser']."'";
		mysql_query($sqlmenu);
		}

}elseif($m=="menuTambah"){
		if($status=="on"){
		$sqlmenu = "UPDATE tb_autorisasi set tambah='Y' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "UPDATE tb_autorisasi set tambah='N' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}
}elseif($m=="menuUbah"){
		if($status=="on"){
		$sqlmenu = "UPDATE tb_autorisasi set ubah='Y' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "UPDATE tb_autorisasi set ubah='N' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}
}elseif($m=="menuHapus"){
		if($status=="on"){
		$sqlmenu = "UPDATE tb_autorisasi set hapus='Y' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "UPDATE tb_autorisasi set hapus='N' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}
}elseif($m=="menuTampil"){
		if($status=="on"){
		$sqlmenu = "UPDATE tb_autorisasi set tampil='Y' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "UPDATE tb_autorisasi set tampil='N' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}
}elseif($m=="menuCetak"){
		if($status=="on"){
		$sqlmenu = "UPDATE tb_autorisasi set cetak='Y' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}elseif($status=="off"){
		$sqlmenu = "UPDATE tb_autorisasi set cetak='N' WHERE grupuser ='".$grupuser['grupuser']."' AND idmenu='".$idmenu."'";
		mysql_query($sqlmenu);
		}
}

redirect("../?mod=viewautorisasi&gid=".$idgrup);
  
?>
