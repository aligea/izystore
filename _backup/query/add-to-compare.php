<?php if(!$_POST) exit('No direct script access allowed');?>
<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/module.php");

//-- deklarasi variabel umum/get/post
$sessionuser = session_id();
$product_id = cegahInject($_POST['product_id']);
$compare = $_SESSION[session_id()]['compare'];

//-- cek dan ambil data product nya
$sql = "SELECT A.id as product_id, C.id as category_id
FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id INNER JOIN tb_catproducts C ON B.category_id = C.id
WHERE A.id = '$product_id'
";
$qry = mysql_query($sql) or die(mysql_error());
$count = mysql_num_rows($qry);
$row_produk = mysql_fetch_array($qry);
mysql_free_result($qry);

//-- insert ke data compare
if($count > 0){
	$compare[$product_id]['product_id'] = $row_produk['product_id'];
	$compare[$product_id]['category_id'] = $row_produk['category_id'];
}
$_SESSION[session_id()]['compare'] = $compare;
echo count($compare);
?>