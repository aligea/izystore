<?php
$sqlsidebannerkiri		= "select * from tb_banner where jenis='kiri' order by id desc limit 0,3";
$qrysidebannerkiri		= mysql_query($sqlsidebannerkiri);
$jlhsidebannerkiri		= mysql_num_rows($qrysidebannerkiri);

while($rowsidebannerkiri=mysql_fetch_array($qrysidebannerkiri)){
$sidebannerkiri[$rowsidebannerkiri['id']]['id']=$rowsidebannerkiri['id'];
$sidebannerkiri[$rowsidebannerkiri['id']]['banner']=ganti_kata(array("../"),"",$rowsidebannerkiri['banner']);

if($rowsidebannerkiri['link']!='#'){
$sidebannerkiri[$rowsidebannerkiri['id']]['link']= 'href="'.$rowsidebannerkiri['link'].'"';
}
}

$smarty->assign("sidebannerskiri", $sidebannerkiri);
$smarty->assign("jlhsidebannerkiri", $jlhsidebannerkiri);

$sqlsidebannerkanan		= "select * from tb_banner where jenis='kanan' order by id desc limit 0,3";
$qrysidebannerkanan		= mysql_query($sqlsidebannerkanan);
$jlhsidebannerkanan		= mysql_num_rows($qrysidebannerkanan);

while($rowsidebannerkanan=mysql_fetch_array($qrysidebannerkanan)){
$sidebannerkanan[$rowsidebannerkanan['id']]['id']=$rowsidebannerkanan['id'];
$sidebannerkanan[$rowsidebannerkanan['id']]['banner']=ganti_kata(array("../"),"",$rowsidebannerkanan['banner']);
if($rowsidebannerkanan['link']!='#'){
$sidebannerkanan[$rowsidebannerkanan['id']]['link']= 'href="'.$rowsidebannerkanan['link'].'"';
}

}

$smarty->assign("sidebannerskanan", $sidebannerkanan);
$smarty->assign("jlhsidebannerkanan", $jlhsidebannerkanan);
?>