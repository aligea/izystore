<?php
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");

$sSearch	= $_GET['sSearch'];
$posnomor	= $_GET['posnomor'];
$operator 	= $_GET['operator'];
$lokasi	 	= $_GET['lokasi'];
$harga	 	= $_GET['harga'];
$kota	 	= $_GET['kota'];
$pulsa	 	= $_GET['pulsa'];
$combocari1	= $_GET['combocari1'];

$jlhcari=-(strlen($sSearch));


if($posnomor!="semua" && $posnomor != "")
{	$i=$i+1;
	switch ($posnomor) {
		case "buntut" : 
			$arrcari[$i]=" tb_nomorcantik.nomor1 LIKE '%".$sSearch."' "; break;   // buntut
		case "tengah":
			$arrcari[$i]=" tb_nomorcantik.nomor1 LIKE '%" . $sSearch . "%' AND substr(tb_nomorcantik.nomor1,$jlhcari)<> '$search' "; break; //tengah
		case "depan":
			$arrcari[$i]=" tb_nomorcantik.nomor1 LIKE '" . $sSearch . "%' "; break;  // nomor depan
	}
}

if($operator!="semua" && $operator != "")
{
	$i=$i+1;
	$arrcari[$i]=" tb_nomorcantik.kartu='" .$operator."' ";
}

if($kota!="semua" && $kota != ""){
	$i=$i+1;
	$arrcari[$i]=" tb_nomorcantik.kota='".$kota."' ";
}

if($pulsa!="semua" && $pulsa != ""){
	$i=$i+1;
	$arrcari[$i]=" tb_nomorcantik.pulsa='".$pulsa."' ";
}

if($lokasi!="semua" && $lokasi != ""){
	$i=$i+1;
	$arrcari[$i]=" tb_nomorcantik.lokasi='".$lokasi."' ";
}

if($harga!="semua" && $harga != "")
{
	$i=$i+1;
	switch ($harga) {
		case "50-100" : 
			$arrcari[$i]=" tb_nomorcantik.harga <= 100000 AND tb_nomorcantik.harga >= 50000 ";break;
		case "100-200":
			$arrcari[$i]=" tb_nomorcantik.harga <= 200000 AND tb_nomorcantik.harga >= 100000 ";break;
		case "200-300":
			$arrcari[$i]=" tb_nomorcantik.harga <= 300000 AND tb_nomorcantik.harga >= 200000 ";break;
		case "300-500":
			$arrcari[$i]=" tb_nomorcantik.harga <= 500000 AND tb_nomorcantik.harga >= 300000 ";break;
		case "500-1000":
			$arrcari[$i]=" tb_nomorcantik.harga <= 1000000 AND tb_nomorcantik.harga >= 500000 ";break;
		case "1000-5000":
			$arrcari[$i]=" tb_nomorcantik.harga <= 5000000 AND tb_nomorcantik.harga >= 1000000 ";break;
		case "5000";
			$arrcari[$i]=" tb_nomorcantik.harga >= 5000000 ";break;
	}
}

$jlharr=count($arrcari);
$sqla="select tb_nomorcantik.nomor1,tb_nomorcantik.pulsa, tb_nomorcantik.harga, tb_kartu.kartu,  tb_user.alamat, tb_nomorcantik.user,tb_user.nama from tb_nomorcantik use index (nomor1) inner join tb_kartu ON tb_nomorcantik.kartu=tb_kartu.kartu inner join tb_user on tb_nomorcantik.user = tb_user.email where ";
$sqlb="";
if($jlharr>0){
for($j=0; $j<=$jlharr;$j++){
	if($j>0 AND $j<>$jlharr){
	$sqlb=$sqlb.$arrcari[$j]." AND ";
	}elseif($j==$jlharr){
	$sqlb=$sqlb.$arrcari[$j];
	}else{
	$sqlb=$arrcari[$j];
	}
}
}else{
$sqlb=" tb_nomorcantik.nomor1 LIKE '%".$sSearch."%'";
}


$jumlahdata=100;
$statushal=0;

if($combocari1 != "semua" AND $combocari1 != ""){
$sql=$sqla."tb_nomorcantik.".$combocari1."='".$sSearch."' AND tb_nomorcantik.status != 'X' order by tb_nomorcantik.harga ASC";
}else{
$sql=$sqla.$sqlb." AND tb_nomorcantik.status != 'X' order by tb_nomorcantik.harga ASC";
}
//echo $sql;
exportMysqlToCsv($sql);
?>