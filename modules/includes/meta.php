<?php
    $smarty = new Smarty;
    $smarty->caching = FALSE;
    
    require_once basepath.'/modules/includes/topnav.php';
    if(isset($_SESSION['login_admin'])){
        $smarty->assign('login_admin', $_SESSION['login_admin']);
    }   
    // $smarty->assign('sessionform', createsessionform());
    $smarty->assign('waktu_server', date("F d, Y H:i:s", time()));
    $smarty->assign('basepath', basepath);
    $smarty->assign('baseurl', baseurl);
    $smarty->assign('baseurlroot', baseurlroot);

    //-- ambil data setting
    $setting = izy::getRow('SELECT * FROM tb_setting');
    
    $allsettings = json_decode($setting['allsettings'], true);
    $path_user = $setting['path_user'];
    if($_SERVER['HTTP_HOST'] == 'localhost'){
        $path_user = 'eshopper';
    }

    $favico = str_replace('..', baseurlroot, $setting['favico']);
    $favico = str_replace('[baseurlroot]', baseurlroot, $favico);
    

    $logo = str_replace('..', baseurlroot, $setting['logo']);
    $logo = str_replace('[baseurlroot]', baseurlroot, $logo);


    //-- sisip data cart
    $carts = ($_SESSION['carts'])? $_SESSION['carts'] : array();
    $smarty->assign("carts", $carts);

    //-- sisip data user / login_user ada di file modules/includes/app-module.php
    $login_customer = cekLoginCustomer();
    $smarty->assign("login_customer", $login_customer);
      
    $smarty->assign("allsettings", $allsettings);
    $smarty->assign("path_user", $path_user);
    $smarty->assign("favico", $favico);
    $smarty->assign("meta_keyword", $setting['metakey']);
    $smarty->assign("meta_description", $setting['metadesc']);
    $smarty->assign("meta_title", $setting['metatitle']);
    $smarty->assign("google_analytics", stripcslashes($setting['google_analytics']));
    $smarty->assign("datasetting", $setting);
    $smarty->assign("setting", $setting);
    $smarty->assign("runningtext", $setting["pengumuman"]);
    $smarty->assign("logo", $logo);

     //-- matikan sistem kalo offline
    if($allsettings['maintenance'] == 'offline'){
        $smarty->display(basepath.'/offline.php');
        die();
    }
?>