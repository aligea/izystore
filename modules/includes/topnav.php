<?php
// $sqltopnav	= "select * from tb_menu_top where parent_id = '0' ORDER BY urut ASC";
// $datatopnav = izy::getAll($sqltopnav);
// foreach ($datatopnav as $rowtopnav) {
// 	if($rowtopnav['url']!=""){
// 		$topnav[$rowtopnav['id']]['parent_id']= $rowtopnav['parent_id'];
// 		$topnav[$rowtopnav['id']]['id']= $rowtopnav['id'];
// 		$topnav[$rowtopnav['id']]['name'] = $rowtopnav['name'];
// 		$topnav[$rowtopnav['id']]['pageid'] = $rowtopnav['pageid'];
// 		$topnav[$rowtopnav['id']]['url']= $rowtopnav['url'];
// 		$topnav[$rowtopnav['id']]['images'] = $rowtopnav['images'];
// 		$topnav[$rowtopnav['id']]['urut']= $rowtopnav['urut '];
// 		$topnav[$rowtopnav['id']]['description']= $rowtopnav['description'];
// 		$topnav[$rowtopnav['id']]['status']= $rowtopnav['status'];
// 		//$topnav[$rowtopnav['id']]['page']= $rowtopnav['page'];
// 	}else if ($rowtopnav['url']==""){
// 		$topnav[$rowtopnav['id']]['parent_id']= $rowtopnav['parent_id'];
// 		$topnav[$rowtopnav['id']]['id']= $rowtopnav['id'];
// 		$topnav[$rowtopnav['id']]['name'] = $rowtopnav['name'];
// 		$topnav[$rowtopnav['id']]['pageid'] = $rowtopnav['pageid'];
// 		//$topnav[$rowtopnav['id']]['url']= $rowtopnav['url'];
// 		$topnav[$rowtopnav['id']]['images'] = $rowtopnav['images'];
// 		$topnav[$rowtopnav['id']]['urut']= $rowtopnav['urut '];
// 		$topnav[$rowtopnav['id']]['description']= $rowtopnav['description'];
// 		$topnav[$rowtopnav['id']]['status']= $rowtopnav['status'];
// 		$topnav[$rowtopnav['id']]['url']= 'page.php?content='.$rowtopnav['page'];
// 	}
	
// 	$sqlsubnav	= "select * from tb_menu_top where parent_id = '".$rowtopnav['id']."'";
// 	$datasubnav = izy::getAll($sqlsubnav);
// 	$jlh = count($datasubnav);
// 	$topnav[$rowtopnav['id']]['jlh']= $jlh;
// 	$subnav= array();
// 	$i=0;
// 	foreach ($datasubnav as $rowsubnav) {
// 		if ($rowsubnav['url']!=""){
// 			$subnav[$i] = array($rowsubnav['name'],$rowsubnav['url'],$jlh);
// 		}else if($rowsubnav['url']==""){
// 			$subnav[$i] = array($rowsubnav['name'],'page.php?content='.$rowsubnav['page'],$jlh);
// 		}
// 		$i++;
// 	}
// 	$topnav[$rowtopnav['id']]['submenu']= $subnav;
// }
// unset($datatopnav);

// -- select menu yang tak ada parentnya dan select yang ada kemudian digabungin (benyamin)
$menu_parent = izy::getAll('SELECT * FROM tb_menu_top WHERE parent_id = 0 ORDER BY urut ASC');
$menu_child = izy::getAll('SELECT * FROM tb_menu_top WHERE parent_id != 0 ORDER BY urut ASC');

foreach ($menu_child as $nav_child) {
	foreach ($menu_parent as $key => $nav) {
		if ($nav_child['parent_id'] == $nav['id']) {
			$menu_parent[$key]['child'][] = $nav_child;
			break;
		}
	}
}

$smarty->assign("topnav", $menu_parent);
?>