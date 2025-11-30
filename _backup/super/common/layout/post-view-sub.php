<?php
session_start();
require("../../koneksi/koneksi.php");
require("../../class/module.php");
?>
<div class="dashboardform" id="layoutSub" style="width:200px;">

<ul class="ulsubtop sortable-list column" id="column-sub">
	<?php 
	$sqlsubtop="select * from tb_menu_top where parent_id='".cegahInject($_GET['path'])."' AND status='1'";
	$qrysubtop=mysql_query($sqlsubtop);
	
	while($rowsubtop=mysql_fetch_array($qrysubtop)){
	$var=$_GET['path'].",".$rowsubtop['id']."";
	echo "<li id='".$rowsubtop['id']."'><span class='namatop".$rowsubtop['id']."'>".$rowsubtop['name'].'</span> <a class="south" title="Edit" onclick="edittop('.$var.'); return false;"  href="#"> Edit</a> <a onclick="hapustop('.$rowsubtop["id"].'); return false;"  href="#" class="south" title="Hapus">Hapus</a></li>';
	}
	?>
</ul>

<button class="izy_add south" onclick="addsub(<?php echo $_GET['path']; ?>); return false;" title="Add submenu"></button>
<button class="izy_delete south" title="Cancel" onclick="cancelSubtop(<?php echo $_GET['path']; ?>); return false;"></button>       
</div>
<div class="clear"></div>
