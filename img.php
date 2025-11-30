<?php
require 'config.php';
require 'libraries/class/izyredbean.php';
require 'libraries/class/classimage.php';

//-- ambil data setting
    $setting = izy::getRow('SELECT * FROM tb_setting');
    $path_user = $setting['path_user'];

    $favico = str_replace('../', '', $setting['favico']);
    $favico = str_replace('[baseurlroot]', baseurlroot, $favico);
    //$favico = (!strpos($favico, basepath))? $favico = baseurl.'/'.$favico : $favico;

    $logo = str_replace('../', '', $setting['logo']);
    $logo = str_replace('[baseurlroot]', baseurlroot, $logo);
    //$logo = (!strpos($logo, baseurl))? $logo = baseurl.'/'.$logo : $logo;

    $allsettings = json_decode($setting['allsettings'], true);

$source = urldecode($_REQUEST['file']);
$source = str_replace('[baseurlroot]', basepath, $source);
$source = str_replace('..', basepath, $source);
$source = str_replace(baseurlroot, basepath, $source);

if(!is_file($source)){
	$source =  str_replace('[baseurlroot]', basepath, $allsettings['logo']);
}


$h = $_REQUEST['h'];
$w = $_REQUEST['w'];


$img = new SimpleImage;
$img->load($source);
$img->resize($w, $h);
$img->output();

?>