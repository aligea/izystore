<?php
$app->map('/contact', 'contact')->via('POST', 'GET');


//-- controller
function contact(){
  	require_once basepath.'/libraries/smarty/Smarty.class.php';
  	require_once basepath.'/modules/includes/meta.php';
  	require_once basepath.'/modules/common/catproducts.php';
  
  	$ym = izy::getAll("SELECT * FROM tb_ym ", array());

  	$ymhtml = array();
  	foreach ($ym as $data) {
  		$data['gambar_on'] = str_replace('[baseurlroot]', baseurlroot,$data['gambar_on']);
  		$data['gambar_off'] = str_replace('[baseurlroot]', baseurlroot,$data['gambar_off']);
  		array_push($ymhtml, ymstatus($data['ymid'],$data['gambar_on'],$data['gambar_off'],$data['nama']));
  	}

  	$smarty->assign("ymhtml",$ymhtml);
  	$smarty->assign("ym",$ym);

  	$smarty->display(basepath."/templates/$path_user/contact.tpl");
}

function ymstatus($yahooid, $img_ol_path, $img_off_path, $title) {
	$yahoo_url = "http://opi.yahoo.com/online?u={$yahooid}&m=a&t=1";
	if (ini_get('allow_url_fopen')) {
		error_reporting(0);
		$yahoo = file_get_contents($yahoo_url);
	} elseif (function_exists('curl_init')) {
		$ch = curl_init($yahoo_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		$yahoo = curl_exec($ch);
		curl_close($ch);
	}
	$yahoo = trim($yahoo);
	if (empty($yahoo)) {
		/* Maybe failed connection.*/
		$imgsrc = $img_off_path;
	} elseif ($yahoo == "01") {
		$imgsrc = $img_ol_path;
	} elseif ($yahoo == "00") {
		$imgsrc = $img_off_path;
	} else {
		$imgsrc = $img_off_path;
	}
	$ym =  '<a href="ymsgr:sendim?' . $yahooid . '" title="' . $title . '">';
	$ym = $ym.'<img style="border:0px;" src="' . $imgsrc . '" alt="' . $title . '" /></a>';

	return $ym;
}

