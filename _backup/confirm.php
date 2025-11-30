<?php 
session_start();
ob_start();
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

include "common/top/meta.php";
include "common/top/topnav.php";
include "common/top/topbanner.php";
include "common/top/logo.php";
include "common/center/post-cart.php";

include "common/center/post-home.php";
include "common/center/post-news.php";
include "common/center/post-featuredproduct.php";

include "common/side/side-leftright.php";
include "common/bottom/footer.php";

if($_SESSION['session_emailUser']==""){
	//redirect("index.php");
}else{
	$sessionnama = $_SESSION['session_namaUser'];
}

$sql_getTrans	= "SELECT A.nofak, C.nama, A.email, 
					CASE
						WHEN B.nama IS NULL THEN '-'
						ELSE B.nama
					END AS 'namaBank', 
					CASE
						WHEN B.rekening IS NULL THEN '-'
						ELSE B.rekening
					END as 'rekening'
					FROM (tb_headtrans A LEFT JOIN tb_bank B ON A.bank = B.id) 
					LEFT JOIN tb_customer C ON A.email = C.username
					WHERE A.nofak = '" . cegahInject($_GET["invoice"]) . "' AND A.username = '".$_SESSION['customer']['username']."' ";
$res_getTrans	= mysql_query($sql_getTrans);
$ds_getTrans	= mysql_fetch_array($res_getTrans);

$dataTrans				= array();
$dataTrans["invoice"]	= $ds_getTrans["nofak"];
$dataTrans["nama"]		= $ds_getTrans["nama"];
$dataTrans["email"]		= $ds_getTrans["email"];
$dataTrans["namaBank"]	= $ds_getTrans["namaBank"];
$dataTrans["rekening"]	= $ds_getTrans["rekening"];

//-- ambil data headtrans 
$nofak = cegahInject($_GET["nofak"]);
$customer_username = $_SESSION['customer']['username'];
$sql = "SELECT * FROM tb_headtrans WHERE nofak = '$nofak' AND username = '$customer_username' ";
$qry = mysql_query($sql) or die(mysql_error());
$data_headtrans = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- ambil data detailtrans
$nofak = $data_headtrans['nofak'];
$sql = "SELECT A.id, A.qty, A.barang, A.harga, B.name as product_name
FROM tb_detailtrans A LEFT JOIN tb_products B ON A.barang = B.id
WHERE A.nofak = '$nofak' AND A.email = '$customer_username'
ORDER BY B.name ASC
";
$qry = mysql_query($sql) or die(mysql_error());
$data_detailtrans = array();
while ($row_detailtrans = mysql_fetch_array($qry)) {
	$data_detailtrans[$row_detailtrans['id']]['id'] = $row_detailtrans['id'];
	$data_detailtrans[$row_detailtrans['id']]['product_name'] = $row_detailtrans['product_name'];
	$data_detailtrans[$row_detailtrans['id']]['harga'] = $row_detailtrans['harga'];
	$data_detailtrans[$row_detailtrans['id']]['qty'] = $row_detailtrans['qty'];
	$data_detailtrans[$row_detailtrans['id']]['total'] = $row_detailtrans['harga'] * $row_detailtrans['qty'];
}
mysql_free_result($qry);


//-- ambil data bank tujuan
$sql = "SELECT * FROM tb_bank ";
$qry = mysql_query($sql) or die(mysql_error());
$databank = array();
while($row_bank = mysql_fetch_array($qry)){
	$databank[$row_bank['id']]['id'] = $row_bank['id'];
	$databank[$row_bank['id']]['nama'] = $row_bank['nama'];
	$databank[$row_bank['id']]['rekening'] = $row_bank['rekening'];
	$databank[$row_bank['id']]['atas_nama'] = $row_bank['atas_nama'];
}
mysql_free_result($qry);


//-- ambil data customer
$sql = "SELECT * FROM tb_customer WHERE username = '$customer_username' ";
$qry = mysql_query($sql) or die(mysql_error());
$data_customer = mysql_fetch_array($qry);
mysql_free_result($qry);

//-- ambil data tb_consfirm
$inv_no = $nofak;
$sql = "SELECT * FROM tb_confirm WHERE inv_no = '$inv_no' ORDER BY id DESC LIMIT 1";
$qry = mysql_query($sql) or die(mysql_error());
$count_confirm = mysql_num_rows($qry);
$row_confirm = mysql_fetch_array($qry);
mysql_free_result($qry);

$smarty->assign('databank', $databank);
$smarty->assign('count_confirm', $count_confirm);
$smarty->assign('data_confirm', $row_confirm);
$smarty->assign('bank_tujuan', $bank_tujuan);
$smarty->assign('data_customer', $data_customer);
$smarty->assign('data_detailtrans', $data_detailtrans);
$smarty->assign('data_headtrans', $data_headtrans);

$smarty->assign("calss_confirm",'class="current"');
$smarty->assign("dataTrans",$dataTrans);
$smarty-> assign("sessionnama",$sessionnama);
$smarty-> assign("sessionemail",$_SESSION["session_emailUser"]);
$smarty->display('template/' . $path_user . '/confirm.tpl');
ob_end_flush();
?>

