<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
 
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");
 
// Ambil variabel pada $_POST
$id			= cegahInject($_GET["id"]);

  
$sqltype="select * from tb_type where kategori='".$id."'";
$qrytype=mysql_query($sqltype);
echo "<select name='".$rowkategoritype['nama']."' id='".$rowkategoritype['nama']."'>";
while($rowtype=mysql_fetch_array($qrytype)){
	echo "<option value='".$rowtype['jenis']."'>".$rowtype['jenis']."</option>";
}
echo "</select>";
  
  
?>
