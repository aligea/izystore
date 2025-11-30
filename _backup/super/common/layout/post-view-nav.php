<?php
if(!isset($_GET['path']))
{ $_GET['path']=0; }else{
  $path=$_GET['path'];
}
?>
<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
	
	var p="menu_top";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delMenutop.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
	var b="content";
	function hapus2(id){
		jConfirm('Anda yakin ?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delDataContent.php?p=content"+"&id="+id+"&path="+<?php echo $_GET['path']; ?>;
		window.location = goUrl;}
		});
	}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>

<?php 
$path=$_GET['path'];
?>

<?php
if($_GET['path']=="")
{ $path=0; }else{
  $path=$_GET['path'];
}
/*------ step 1 */
$Paging = new PagedResults();
$Paging->ResultsPerPage = 15;
$Paging->LinksPerPage = 12;
$Paging->PageVarName = "page";
$url_tambahan="mod=viewnav&amp;path=".$_GET['path'];
if($_GET['page'] > 1){
  $endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}
/*------ end step 1 */

if($_GET['do']=="del" OR $nrec > 0){
//=====================================  Jika record kosong pada saat filter kategori didalamnya maka kosong nilainya
	
	$cekcat="SELECT * FROM tb_menu_top WHERE parent_id='".$_GET['id']."'";
	$ncekcat=mysql_num_rows(mysql_query($cekcat));

	if($ncekcat>0 OR $nrec<>0){
	  echo "Masih ada subcategories didalamnya";
	}else{
	
	  $cekpro="SELECT * FROM tb_menu_top A inner join tb_menu_link B on A.id = B.product_id WHERE B.category_id ='".$_GET['id']."'";
	  $ncekpro=mysql_num_rows(mysql_query($cekpro));
	  if($ncekpro>0){
		echo '<div class="notification attention png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Masih ada File di dalam, File Produk harus dihapus terlebih dahulu</div></div>';
	  }else{
		  $csql="DELETE FROM tb_menu_top WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		echo '<div class="notification success png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Data berhasil dihapus</div></div>'; 
	  }
	}
} elseif ($_GET['do']=="delp"){
		  $csql="DELETE FROM tb_menu_top WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		  $csql="DELETE FROM tb_menu_top WHERE product_id='".$_GET['id']."'";
		  mysql_query($csql);
		  echo '<div class="notification success png_bg">
					<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
					<div>Data berhasil dihapus</div></div>'; 

}

	$sql="SELECT * FROM tb_menu_top WHERE parent_id='".$path."'";
	$result=mysql_query($sql);
	$nrec=mysql_num_rows($result);
//===================================================== category sudah kosong, maka dimunculkan data product
if($nrec == 0) {
$query_rcat = "SELECT * FROM tb_content A inner join tb_menu_link B ON A.id = B.product_id WHERE B.category_id='".$path."'";
$query_limit_rcat = sprintf("%s LIMIT %d, %d", $query_rcat,  $endoffset, $Paging->ResultsPerPage);
$rcat = mysql_query($query_limit_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}else{
$query_rcat = "SELECT * FROM tb_menu_top WHERE parent_id='".$path."'";
$query_limit_rcat = sprintf("%s LIMIT %d, %d", $query_rcat,  $endoffset, $Paging->ResultsPerPage);
$rcat = mysql_query($query_limit_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}

// ====================================================
/*---- step 2 */
   $Paging->TotalResults = mysql_num_rows(mysql_query($query_rcat));
/*---- end step 2 */
   /* If you want to change options, do so like this INSTEAD of changing them directly in the class! */

   /* Get our array of valuable paging information! */
  $path=$_GET['path'];
   $InfoArray = $Paging->InfoArray();
  $sqlcat="SELECT * FROM tb_menu_top WHERE id='$path'";
  $qrycat=mysql_query($sqlcat);
  $namacat=mysql_fetch_assoc($qrycat);
  $sqlbread="select 
       node.name as node_name 
     , up1.name as up1_name 
     , up2.name as up2_name 
     , up3.name as up3_name 
     , node.id as node_id 
     , up1.id as up1_id 
     , up2.id as up2_id 
     , up3.id as up3_id 
  from tb_menu_top as node
left outer 
  join tb_menu_top as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_menu_top as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_menu_top as up3
    on up3.id = up2.parent_id
WHERE node.id='$path'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>


<div class="dashboard">

<div class="grid_13">
<h3>
	  <?php echo "<a href='?mod=viewnav&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewnav&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewnav&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewnav&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewnav&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo "<a href='?mod=viewnav&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 
</h3>
</div>

<div class="grid_3">
<p align="right">
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewnav'; return false;"></button>
<?php if($nrec == 0 AND $nbaris==0 ){  // jika data yang dimunculkan ada data produk ?> 
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=insnav&amp;path=<?php echo $path; ?>'"></button>
<?php }elseif($nbaris>0 AND $nrec>0){ ?>
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=insnav&amp;path=<?php echo $path; ?>'"></button>
<?php  
}
?>


</p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height="20">
		<td width="80%">MENU NAVIGATOR</td>
	  <td></td>
	</tr>

<?php
$silang=0;
while ($baris = mysql_fetch_assoc($rcat)){ 
?>

<tr class="table-view" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  
  <td>      <span style=" <?php echo $cclass; ?>">
      <?php  	
	  if($nrec>0){ ?>
	  <button class="izy_cat south" title="Folder / Folder" onclick="window.location = '?mod=viewnav&amp;path=<?php echo $baris['id']; ?>'"></button>
	  <?php } ?>
      <?php echo $row_rcat['name']; ?>
      </span>
	  <?php echo $baris['name']; ?></td>
  <td>

	  <?php if($nrec==0) {?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updnav&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
	  <?php }else{ ?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updnav&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
      <?php } ?>


	  <?php if($nrec==0) {?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus2(this.id)"></button>
	  <?php }else{ ?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
      <?php } ?>

	  <?php if($nrec==0) {?>
      <button class="izy_move south" title="Move / Pindah" id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=movenav&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
	  <?php }else{ ?>
      <button class="izy_move south" title="Move / Pindah"  id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=movenav&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
      <?php } ?>
      


</td>
 </tr>
<?php }?>
</table>

</div>
<div class="clear"></div>
" 