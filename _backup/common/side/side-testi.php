<?php
$sqlsidetesti="select id, tanggal, nama, email, pesan from tb_testi order by tanggal DESC LIMIT 0,3";
$qrysidetesti=mysql_query($sqlsidetesti);

while($rowsidetesti=mysql_fetch_array($qrysidetesti)){

$sidetesti[$rowsidetesti['id']]['id']		= $rowsidetesti['id'];
$sidetesti[$rowsidetesti['id']]['nama']		= $rowsidetesti['nama'];
$sidetesti[$rowsidetesti['id']]['email']	= $rowsidetesti['email'];
$sidetesti[$rowsidetesti['id']]['pesan']	= ganti_kata(array("<p>","</p>"),"",$rowsidetesti['pesan']);

$tahun = pisahstring($rowsidetesti['tanggal'],"-",0); 
$bulan = pisahstring($rowsidetesti['tanggal'],"-",1);
$hari  = pisahstring($rowsidetesti['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);
$tanggal=$hari."/".$bulan."/".$tahun;

$sidetesti[$rowsidetesti['id']]['tanggal']		= $tanggal;
}

$smarty->assign("sidetesti", $sidetesti);
?>

