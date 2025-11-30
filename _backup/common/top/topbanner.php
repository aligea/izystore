<?php
$sqlbanner		= "select * from tb_banner";
$qrybanner		= mysql_query($sqlbanner);
$i=0;
while($rowbanner=mysql_fetch_array($qrybanner)){
	$banner[$i]['id']=$rowbanner['id'];
	$banner[$i]['jenis']=$rowbanner['jenis'];
	$banner[$i]['title']=$rowbanner['title'];
	$banner[$i]['link']=$rowbanner['link'];
	$banner[$i]['banner']=ganti_kata(array("../"),"",$rowbanner['banner']);
	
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
$smarty->assign("banner", $banner);
?>


