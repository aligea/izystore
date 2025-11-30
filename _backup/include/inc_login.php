<?php
session_start();

require_once ("../Connections/dbconn.php");
require_once ("../class/module.php");
require_once ("../class/json.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT
A.*
FROM tb_customer AS A 
WHERE A.username='$username' and A.password='$password' 
";
$qry = mysql_query($sql) or die(mysql_error());
$row = mysql_fetch_array($qry);
if ($row != "" && $password == $row['password']) {
	$_SESSION['session_emailUser'] = $row['email'];
	$_SESSION['session_namaUser'] = $row["nama"];
	$_SESSION['session_grupuserUser'] = $row["grupuser"];

	$_SESSION['customer'] = $row;
	$_SESSION['customer']['session_id'] = session_id();
	$_SESSION['login_customer'] = $_SESSION['customer'];

	$tanggal = date("d-m-Y");
	$tgllogin = yyyymmdd($tanggal);
	$sql2 = "update tb_customer set tgllogin='" . $tgllogin . "' where email='" . $_SESSION['session_emailUser'] . "'";
	$qry2 = mysql_query($sql2);

	$status = 'berhasil';

} else {
	$_SESSION['session_page'] == "gagal_login";

	$status = $berhasil = "gagal";
}
die($status);
?>
