<?php
$sqltopnav	= "select * from tb_menu_top where parent_id = '0' ORDER BY urut ASC";
$qrytopnav	= mysql_query($sqltopnav);
while($rowtopnav = mysql_fetch_array($qrytopnav)){
	if($rowtopnav['url']!=""){
		$topnav[$rowtopnav['id']]['parent_id']= $rowtopnav['parent_id'];
		$topnav[$rowtopnav['id']]['id']= $rowtopnav['id'];
		$topnav[$rowtopnav['id']]['name'] = $rowtopnav['name'];
		$topnav[$rowtopnav['id']]['pageid'] = $rowtopnav['pageid'];
		$topnav[$rowtopnav['id']]['url']= $rowtopnav['url'];
		$topnav[$rowtopnav['id']]['images'] = $rowtopnav['images'];
		$topnav[$rowtopnav['id']]['urut']= $rowtopnav['urut '];
		$topnav[$rowtopnav['id']]['description']= $rowtopnav['description'];
		$topnav[$rowtopnav['id']]['status']= $rowtopnav['status'];
		//$topnav[$rowtopnav['id']]['page']= $rowtopnav['page'];
	}else if ($rowtopnav['url']==""){
		$topnav[$rowtopnav['id']]['parent_id']= $rowtopnav['parent_id'];
		$topnav[$rowtopnav['id']]['id']= $rowtopnav['id'];
		$topnav[$rowtopnav['id']]['name'] = $rowtopnav['name'];
		$topnav[$rowtopnav['id']]['pageid'] = $rowtopnav['pageid'];
		//$topnav[$rowtopnav['id']]['url']= $rowtopnav['url'];
		$topnav[$rowtopnav['id']]['images'] = $rowtopnav['images'];
		$topnav[$rowtopnav['id']]['urut']= $rowtopnav['urut '];
		$topnav[$rowtopnav['id']]['description']= $rowtopnav['description'];
		$topnav[$rowtopnav['id']]['status']= $rowtopnav['status'];
		$topnav[$rowtopnav['id']]['url']= 'page.php?content='.$rowtopnav['page'];
	}
	
	$sqlsubnav	= "select * from tb_menu_top where parent_id = '".$rowtopnav['id']."'";
	$qrysubnav	= mysql_query($sqlsubnav);
	$jlh		= mysql_num_rows($qrysubnav);
	$topnav[$rowtopnav['id']]['jlh']= $jlh;
	$subnav= array();
	$i=0;
	while ($rowsubnav= mysql_fetch_array($qrysubnav)){
		if ($rowsubnav['url']!=""){
			$subnav[$i] = array($rowsubnav['name'],$rowsubnav['url'],$jlh);
		}else if($rowsubnav['url']==""){
			$subnav[$i] = array($rowsubnav['name'],'page.php?content='.$rowsubnav['page'],$jlh);
		}
		$i++;
	}
	$topnav[$rowtopnav['id']]['submenu']= $subnav;
}

if($_SESSION['session_emailUser']==""){
$displaynone	= 'style="display:none;"';
}else {
$displaynone	= '';
}

$smarty->assign("topnav", $topnav);
$smarty->assign("runningtext", get_setting("pengumuman"));
$smarty->assign("displaynone", $displaynone);
$smarty->assign("sessionuser",$_SESSION['session_emailUser']);

?>