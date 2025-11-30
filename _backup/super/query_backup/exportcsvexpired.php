<?php
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");

$tgl1	= $_GET['tgl1'];
$tgl2 	= $_GET['tgl2'];

$sql="select A.id,A.nomor1,A.tgl_jual,A.harga, A.harga_beli, A.pulsa, A.kartu From tb_nomorcantik A where tgl_expired >= '".$tgl1."' AND tgl_expired <= '".yyyymmdd($tgl2)."' AND status != 'X'";
exportMysqlToCsv($sql);
?>