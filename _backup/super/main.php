<?php
session_start();
require_once("koneksi/koneksi.php");
require_once('class/classpage.php');
require_once("class/module.php");
require_once('../class/whosonline.php');
require_once("class/count_visitors_class.php"); //classes is the map where the class file is stored

mysql_select_db($database_dbconn);
if(!isset($_SESSION['session_grupuserAdmin']) OR !isset($_SESSION['session_namaAdmin'])  OR !isset($_SESSION['session_emailAdmin'])){
redirect("index.php");	
}

cek_sessionlogin();
?>

<!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Izy Webstore - CMS System</title>
		<link rel="stylesheet" type="text/css" href="css/reset.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/text.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/grid.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/layout.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/nav.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/button.css" media="screen" />
		<!--[if IE 6]><link rel="stylesheet" type="text/css" href="css/ie6.css" media="screen" /><![endif]-->
		<!--[if IE 7]><link rel="stylesheet" type="text/css" href="css/ie.css" media="screen" /><![endif]-->
        
        <link rel="stylesheet" href="css/validate/validate.css" type="text/css"> <!-- Body New list -->
        <link rel="stylesheet" type="text/css" href="css/dialog/jquery.alerts.css"><!-- Table Filter -->
        <link rel="stylesheet" href="css/pagination.css" type="text/css" />
        <!-- <link rel="stylesheet" href="css/select.css" type="text/css" /> -->
        <link rel="stylesheet" type="text/css" href="css/tipsy.css"  media="screen" />
        

        <link rel="stylesheet" href="css/jquery.notice.css" type="text/css" />
        <link rel="stylesheet" type="text/css" href="css/jquery.lightbox-0.5.css" media="screen" />
        <link rel="stylesheet" href="css/table.css" type="text/css"> <!-- Body website -->
        <link rel="stylesheet" type="text/css" href="css/tablefilter/tableFilter.css"><!-- Table Filter -->
        <link rel="stylesheet" type="text/css" href="css/tablefilter/tableFilter.aggregator.css"><!-- Table Filter -->
        <link rel="stylesheet" type="text/css" href="css/dashboard.css" media="screen" />
        <link rel="stylesheet" type="text/css" href="css/statistik.css" media="screen" />
        <link rel="stylesheet" href="css/breadcrumb.css" type="text/css">
        <link rel="stylesheet" type="text/css" href="js/fancybox/jquery.fancybox-1.3.4.css" media="screen" />

		<script type="text/javascript" src="js/jquery-1.5.2.min.js"></script>
        <script type="text/javascript" src="js/tablefilter/daemachTools-packed.js"></script>
		<script type="text/javascript" src="js/jquery.tools.min.js"></script>
        <script type="text/javascript" src="js/jquery-ui.js"></script>
        <script type="text/javascript" src="js/jquery.validate.js"></script>
        <script type="text/javascript" src="js/jquery.alerts.js"></script>
        <script type="text/javascript" src="js/jquery.busy.js"></script>
        <script type="text/javascript" src="js/ajaxfileupload.js"></script>

        <!--for tooltipsmenu-->
        

        <script type="text/javascript" src="js/jquery.tipsy.js"></script>
        <!-- <script type="text/javascript" src="js/tablefilter/jquery-packed.js"></script>-->
        <script type="text/JavaScript" src="js/tablefilter/jquery.cookies-packed.js"></script>
		<script src="js/fancybox/jquery.fancybox-1.3.4.js" type="text/javascript"></script>
        <script type="text/javascript" src="js/tablefilter/prototypes-packed.js"></script>
		<script type="text/javascript" src="js/tablefilter/json-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.truemouseout-packed.js"></script>
		<script type="text/javascript" src="js/tablefilter/jquery.tableFilter-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.tableFilter.aggregator-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.tableFilter.columnStyle-packed.js"></script>
		<script type="text/javascript" src="js/jquery.lightbox-0.5.js"></script>
		<link rel="stylesheet" type="text/css" href="css/external.css" media="screen" />

	</head>
	<body onLoad='$("#viewdata").eq(0).tableFilter();' style="margin-bottom:0px; padding-bottom:0px;">
    

    
		<div class="container_16" style="background-color:#EAEAEA">
        <div class="headbar">
        <div style="width:1024px; margin:0 auto">
        <span style="float:left; padding-top:14px;"><a href="http://www.izywebstore.com/" target="_blank"><img src="images/izy_admin_logo.png" /></a></span>
        <?php
		$tahun = pisahstring(date("d-m-Y"),"-",2); 
		$bulan = pisahstring(date("d-m-Y"),"-",1);
		$hari  = pisahstring(date("d-m-Y"),"-",0);
		$namahari= hari(date("Y-m-d"));
		$tanggal=$hari."-".$bulan."-".$tahun;

		?>
		<div id="loader" style="margin:0 auto; background-color:#999"></div>
        <div style="float:right; padding-top:14px;">
        <ul>
        <li><span class="putih"><?php echo $namahari." , "; ?></span><span class="hari abu2" ><?php echo $tanggal;?></span></li>
        <li><strong>User : <?php echo strtolower($_SESSION['session_namaAdmin']); ?></strong> | <a href="?mod=upduser&gid=2&id=11" style="color:#CCC">Edit Profil | <a  style="color:#CCC" href="logout.php">Logout</a></a></li>
        </ul>
        </div>
        
        <div class="clear"></div>
        </div>
        </div>
        
        <!-- End of Header -->
        <?php  //include "common/post-topnav.php"; ?>
		<div class="clear"></div>

        <?php  // include "common/post-middle-info.php"; ?>
        <?php  // include "common/post-grid.php"; ?>
        <?php  // include "common/post-kwick.php"; ?>
        <?php  // include "common/post-left.php"; ?>
        <?php  include "post-center.php"; ?>
        <?php  //include "common/post-right.php"; ?>
            
		<div class="clear"></div>
		</div>
    <div class="container_16" style=" border-top: 6px solid #C06; position:fixed; bottom:0px;">
        <?php  //include "footer.php"; ?>
        <div class="clear"></div>
    </div>
  

</body>
</html>