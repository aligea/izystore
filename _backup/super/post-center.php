<script type="text/javascript">
$(document).ready(function(){
	$("#tutorial").click(function(){
		$.fancybox({
			href : "common/tutorial/post-load-tutorial.php"
		});
	});
});
</script>

<?php
if(isset($_GET['mod'])){
$sqldashnav="select A.namamenu, A.setting, A.namamodule, A.linkmenu, A.namafile, A.status,B.url, B.keterangan, B.groupmenu from tb_menu A INNER JOIN tb_gmenu B ON A.idgroup = B.id INNER JOIN tb_autorisasi C ON A.id = C.idmenu where C.grupuser='".$_SESSION['session_grupuserAdmin']."' AND A.setting ='toolbar' AND B.id='".$_GET['gmenu']."' ORDER BY B.urut ";
$qrydashnav = mysql_query($sqldashnav);
?>
<div class="dashtoolbar">
<ul id="toolbar">
	<?php
	if(!isset($_GET['mod'])){
	$vClass="class='current'";
	}else{
	$vClass="";
	} 
	?>
	<li <?php echo $vClass; ?>><a href="index.php">Home</a></li>
    <?php
	while($rowdashnav=mysql_fetch_array($qrydashnav)){ 
	if($_GET['mod']==$rowdashnav['namamodule']){
	$vClass="class='current'";
	}else{
	$vClass="";
	} 
	?>
	<li <?php echo $vClass; ?>><a href="?mod=<?php echo $rowdashnav['namamodule']; ?>&amp;gmenu=<?php echo $_GET['gmenu'];?>"><?php echo $rowdashnav['namamenu']; ?></a>
    <?php
	}
	?>
    <li style="float:right"><a id="tutorial" href="#">View Tutorial</a></li>
</ul>
</div>
<?php 
}
includeModule($_SESSION['session_grupuserAdmin']); 
?>            
