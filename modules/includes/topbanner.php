<?php
$sqlbanner		= "select * from tb_banner";
$databanner = izy::getAll($sqlbanner);
$i=0;

foreach ($databanner as $rowbanner) {
	$banner[$i]['id']=$rowbanner['id'];
	$banner[$i]['jenis']=$rowbanner['jenis'];
	$banner[$i]['title']=$rowbanner['title'];
	$banner[$i]['link']=$rowbanner['link'];

	$images = str_replace('../', '', $rowbanner['banner']);


	//$banner[$i]['banner'] = resizeBanner($images);


	
	if($rowbanner['link']!='#'){
		$banner[$i]['url']='href="'.$rowbanner['link'].'"';
	}
	
	if($rowbanner['jenis'] == 'link'){
		$banner[$i]['target'] = "target='_blank'";
	}else{
		$banner[$i]['target'] = "";
	}
		
	$banner[$i]['keterangan'] = $rowbanner['keterangan'];
	$i++;
}
unset($databanner);
$smarty->assign("banner", $banner);
?>


