<?php
$sqlsetting		= "select nama, alamat, telpon, email, kota from tb_setting";
$qrysetting		= mysql_query($sqlsetting);
$rowsetting		= mysql_fetch_array($qrysetting);


$setting['nama']		=$rowsetting['nama'];
$setting['alamat']		=$rowsetting['alamat'];
$setting['email']		=$rowsetting['email'];
$setting['telpon']		=$rowsetting['telpon'];
$setting['kota']		=$rowsetting['kota'];


$smarty->assign("setting", $setting);
?>