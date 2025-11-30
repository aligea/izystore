<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");

$idtab = cegahInject($_GET['vid']); 

if($idtab=="all"){
$sqldash="SELECT B.namamenu,B.idgroup, B.setting, B.namamodule, B.linkmenu, B.namafile, B.status, B.urut, C.groupmenu, C.keterangan from tb_autorisasi A inner join tb_menu B on A.idmenu = B.id inner join tb_gmenu C on B.idgroup = C.id
where A.grupuser='".$_SESSION['session_grupuserAdmin']."' AND B.setting='dashboard' 
ORDER BY B.namafile asc ";
}else{
$sqldash="SELECT B.namamenu,B.idgroup, B.setting, B.namamodule, B.linkmenu, B.namafile, B.status, B.urut, C.groupmenu, C.keterangan from tb_autorisasi A inner join tb_menu B on A.idmenu = B.id inner join tb_gmenu C on B.idgroup = C.id
where A.grupuser='".$_SESSION['session_grupuserAdmin']."' AND B.setting='dashboard' AND B.tab='$idtab' 
ORDER BY B.namafile asc ";
}
$qrydash=mysql_query($sqldash);
$kol = 1;
while($rowdash=mysql_fetch_array($qrydash)){
?>
<script type='text/javascript'>
  $(function() {
    $('.west').tipsy({gravity: 'w'});
    $('.north').tipsy({gravity: 'n'});
    $('.south').tipsy({gravity: 's'});
    $('.east').tipsy({gravity: 'e'});
  });
</script>
<div class="grid_4 north" title="Click me"  style="heigh:77px; margin-bottom:20px; cursor:pointer" onclick="window.location='?mod=<?php echo $rowdash['namamodule']; ?>&gmenu=<?php echo $rowdash['idgroup']; ?>'">
<div class="bgdashboard">  
    <img class="imgdash" src="<?php echo $rowdash['namafile']; ?>">
	<div class="dash_title" style="margin-top:5px;"><strong><?php echo $rowdash['namamenu']; ?></strong></div>
    <div class="dash_simple"><?php echo $rowdash['keterangan']; ?></div>
</div>
</div>
<?php 
$kol++;
if($kol>=5){
	echo "<div class='clear'></div>";
	$kol=1;
}
} 
?>
<div class="clear"></div>