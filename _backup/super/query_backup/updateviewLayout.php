<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
// Ambil variabel pada $_POST

// update Top navigasi beserta urutan tb_menu_top   column-top=24,38,25,45&column-left=20,19,7,18,11,3,6&column-center=64,65,66&column-right=&column-off=&columnLR-off=12,1,9,24,13,5,22,16,4,8,23,2,10,21,15,14&column-center-off=&

$sortorder	  = cegahInject($_POST["sortorder"]);
$kolom = explode("&",$sortorder);
$kolomTop = str_replace("column-top=","", $kolom[0]);
$arrTop = explode(",",$kolomTop);
$jlhTop = count($arrTop) - 1;

for($i=0; $i <= $jlhTop; $i++){
	$urut=$i+1;
	$sqlmenutop="update tb_menu_top set urut='".$urut."', status='1' WHERE id='".$arrTop[$i]."'";
	$qrymenutop=mysql_query($sqlmenutop);
}

//$sqlhapusall="UPDATE tb_layout set urut='0', posisi=''";
//$qryhapusall=mysql_query($sqlhapusall);

//update Left dan right container left
$urut=0;
$column_left  = cegahInject($_POST['column-left']); 
$kolomLeft = str_replace("column-left=","", $kolom[1]);
$arrLeft = explode(",",$kolomLeft);
$jlhLeft = count($arrLeft) - 1;

for($i=0; $i <= $jlhLeft; $i++){
	$urut=$i+1;
	$sqlmenuleft="update tb_layout set posisi='left', urut='".$urut."', status='1' WHERE id='".$arrLeft[$i]."'";
	$qrymenuleft=mysql_query($sqlmenuleft);
}


$urut=0;
$column_right = cegahInject($_POST['column-right']); 

$kolomRight = str_replace("column-right=","", $kolom[3]);
$arrRight = explode(",",$kolomRight);
$jlhRight = count($arrRight) - 1;

for($i=0; $i <= $jlhRight; $i++){
	$urut=$i+1;
	$sqlmenuright="update tb_layout set posisi='right', urut='".$urut."',status='1' WHERE id='".$arrRight[$i]."'";
	$qrymenuright=mysql_query($sqlmenuright);
}


$urut=0;
$column_lroff = cegahInject($_POST['columnLR-off']); 
$kolomlroff = str_replace("columnLR-off=","", $kolom[5]);
$arrlroff = explode(",",$kolomlroff);
$jlhlroff = count($arrlroff) - 1;

for($i=0; $i <= $jlhlroff; $i++){
	$urut=$i+1;
	$sqllroff="update tb_layout set posisi='right', urut='".$urut."',status='0' WHERE id='".$arrlroff[$i]."'";
	$qrylroff=mysql_query($sqllroff);
}

//update center container center
$urut=0;
$column_center  = cegahInject($_POST['column-center']); 
$kolomCenter = str_replace("column-center=","", $kolom[2]);
$arrCenter = explode(",",$kolomCenter);
$jlhCenter = count($arrCenter) - 1;

for($i=0; $i <= $jlhCenter; $i++){
	$urut=$i+1;
	$sqlmenucenter="update tb_layout set posisi='center', urut='".$urut."', status='1' WHERE id='".$arrCenter[$i]."'";
	$qrymenucenter=mysql_query($sqlmenucenter);
}

$urut=0;
$column_center_off  = cegahInject($_POST['column-center-off']); 
$kolomCenterOff = str_replace("column-center-off=","", $kolom[6]);
$arrCenterOff = explode(",",$kolomCenterOff);
$jlhCenterOff = count($arrCenterOff) - 1;

for($i=0; $i <= $jlhCenterOff; $i++){
	$urut=$i+1;
	$sqlmenucenteroff="update tb_layout set posisi='center', urut='".$urut."', status='0' WHERE id='".$arrCenterOff[$i]."'";
	$qrymenucenteroff=mysql_query($sqlmenucenteroff);
}




// update Top navigasi di widget OFF tb_menu_top
$column_off = cegahInject($_POST['column-off']);
$kolomOff = str_replace("column-off=","", $kolom[4]);
$arrOff = explode(",",$kolomOff);
$jlhOff = count($arrOff) - 1;

for($i=0; $i <= $jlhOff; $i++){
	$urut=$i+1;
	$sqlmenuoff="update tb_menu_top set status='0', urut='".$urut."' WHERE id='".$arrOff[$i]."'";
	$qrymenuoff=mysql_query($sqlmenuoff);
}

?>
