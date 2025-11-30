<?php
$sqlbannerbawah		= "select * from tb_banner where jenis='bawah'";
$qrybannerbawah		= mysql_query($sqlbannerbawah);
while($rowbannerbawah=mysql_fetch_array($qrybannerbawah)){
$bannerbawah[$rowbannerbawah['id']]['id']=$rowbannerbawah['id'];
$bannerbawah[$rowbannerbawah['id']]['jenis']=$rowbannerbawah['jenis'];
$bannerbawah[$rowbannerbawah['id']]['title']=$rowbannerbawah['title'];
$bannerbawah[$rowbannerbawah['id']]['link']=$rowbannerbawah['link'];
$bannerbawah[$rowbannerbawah['id']]['banner']=ganti_kata(array("../"),"",$rowbannerbawah['banner']);
}

$smarty->assign("bannerbawah", $bannerbawah);


?>


