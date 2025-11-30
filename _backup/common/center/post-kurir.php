<?php

//-- ambil data kurir
$sql = "SELECT id, nama FROM tb_kurir ORDER BY ID DESC";
$qry = mysql_query($sql) or die(mysql_error());
$datakurir = array();
while($row_kurir = mysql_fetch_array($qry)){
	$datakurir[$row_kurir['id']]['id'] = $row_kurir['id'];
	$datakurir[$row_kurir['id']]['nama'] = $row_kurir['nama'];
}
$smarty->assign("datakurir", $datakurir);

?>