<?php
$sql = "SELECT * FROM tb_banner ORDER BY id DESC";
$databanner = izy::getAll($sql);

$allbanner = array();
$i = 0;
foreach ($databanner as $banner) {
	$imgbanner = str_replace('../', '', $banner['banner']);
	$imgbanner = str_replace('[baseurlroot]', baseurlroot, $imgbanner);

	$banner_width = ($allsettings['image_banner_width'] != "")? $allsettings['image_banner_width'] : 1135;
	$banner_height = ($allsettings['image_banner_height'] != "")? $allsettings['image_banner_height'] : 400;



	//$banner['imgbanner'] = resizeImage($imgbanner, $banner_width, $banner_height);

	$allbanner[$banner['jenis']][$i] = $banner;

	$i++;
}

$smarty->assign('allbanner', $allbanner);
$smarty->assign('databanner', $databanner);
?>