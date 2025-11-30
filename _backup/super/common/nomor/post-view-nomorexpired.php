<?php
session_start();
require_once("../koneksi/koneksi.php");
require_once('../class/classpage.php');
require_once("../class/module.php");
mysql_select_db($database_dbconn);

$sqldataexpired = "select * from tb_nomorcantik where tgl_expired='".$_GET['tglexpired']."' AND user='".$_SESSION['session_emailAdmin']."'";
$qrydataexpired = mysql_query($sqldataexpired);
$jlhdataexpired = mysql_num_rows($qrydataexpired);
?>
<h2 style="font-family:'Times New Roman', Times, serif">Total ada <?php echo $jlhdataexpired; ?> Nomor yang akan expired  di Tanggal 
<?php echo ddmmyyyy($_GET['tglexpired']); ?></h2>
<?php


while($rowdataexpired = mysql_fetch_array($qrydataexpired)){
	echo $rowdataexpired['nomor']. ", "; 
}

?>