<?php
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");
mysql_select_db("db_transter");

$sqlgmenu="SELECT * FROM tb_gmenu";
$qrygmenu=mysql_query($sqlgmenu);

while($rowgmenu=mysql_fetch_array($qrygmenu)){
	$groupmenu = $rowgmenu['groupmenu'];
	$id = $rowgmenu['id'];
	
?>

<div class="left-body">
<h3 class="left-heading"><div class="menu-heading">Main menu</div></h3>
<div class="left-content">
<ul class="side-categories">
<?php
$sqlmn="SELECT * FROM tb_menu where idgroup ='".$id."' ";
$qrymn=mysql_query($sqlmn);

while($rowmn=mysql_fetch_array($qrymn)) {
if ($rowmn['linkmenu']=='-'){
$linkmenu = "index.php";
}else {
$linkmenu ="?mod=".$rowmn['namamodule'];
}
$namamenu =$rowmn['namamenu']
?>
<li><a href="<?php echo $linkmenu ?>"><?php echo $namamenu ?></a></li>
<?php }?>
</ul>

</div>
</div>
<?php }?>
