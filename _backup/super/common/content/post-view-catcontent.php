<?php
if(!isset($_GET['path']))
{ $_GET['path']=0; }else{
  $path=$_GET['path'];
}
?>

<script type="text/javascript">
	function ubahcatcontent(id){
		var path= $("#ubahcatcontent"+id).attr("value");
		var id = id;
		$.ajax({  
		type: "POST",  
		url: "query/movecontent.php",  
		data: { id: id, path: path },  
		success: function(r) {
		$("#tr"+id).slideUp();
		}  
		}); 
	}
	

	function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

	function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
	
	function hapus(id){
	var p="catcontent";
	var id=id;
		jConfirm('Anda yakin mau hapus ?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delcatcontent.php?p="+p+"&id="+id+"&path=<?php echo($_GET["path"]); ?>";
		//window.location = goUrl;
			$.ajax({
				type : "POST",
				url : "query/delcatcontent.php",
				data : "id=" + id,
				success : function(r){
					if(r == "yes")
						$("#tr" + id).fadeOut("slow");
					else
						jAlert("Artikel ini mengandung subkategori atau berita didalamnya. Hapus gagal", "Pesan");
				}
			});
		}
		});
	}
	
	function hapus2(id){
		jConfirm('Anda yakin ?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delDataContent.php?p=content"+"&id="+id+"&path="+<?php echo $_GET['path']; ?>;
		//window.location = goUrl;
			var b="content";
			$.ajax({
				type : "POST",
				url : "query/delDataContent.php",
				data : "p=" + b + "&id=" + id,
				success : function(r){
					$("#tr" + id).fadeOut("slow");
				}
			});
		}
		});
	}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>


<script type="text/javascript">
/* THIS WAY WE DO MULTIPLE */
$(document).ready(function(){
	$("#chkTotal").click(function(){
		$(".chkProduct").each(function(){
			$(this).attr("checked", $("#chkTotal").attr("checked"));
		});
		//alert($(this).attr('checked'));
	});
	
		$("#hapusCek").click(function(){
		njumlahcek=$(".chkProduct:checked").length;
		if(njumlahcek>0){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		
			if(r){
				$("#deleteStatus").html("Counting..");
				var ctrHapus = 0;
				$(".chkProduct").each(function(){
					//ctrHapus += 1;
					if($(this).attr("checked")){
						ctrHapus += 1;
					}
				});
				
				var ctrDelete = 0;
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						$.ajax({
							type	: "POST",
							url		: "query/deleteMultiContent.php",
							data	: "id=" + $(this).attr("value"),
							success	: function(r){
								//alert(r);
								ctrDelete++;
								$("#deleteStatus").html("Del " + ctrDelete + "/" + ctrHapus);
							}
						});
							$("#tr" + $(this).val()).slideUp();
							//window.location = "";
						
					}
				});
				jAlert(ctrHapus + " Product telah dihapus");
			}
		});
		}else{
		jAlert("Tidak ada data yang dihapus");
		}
		});

});
/* OK. THAT'S ALL BUDDY */
</script>
<?php 
$path=$_GET['path'];
?>

<?php
if($_GET['do']=="del" OR $nrec > 0){
//=====================================  Jika record kosong pada saat filter kategori didalamnya maka kosong nilainya
	
	$cekcat="SELECT * FROM tb_catcontent WHERE parent_id='".$_GET['id']."'";
	$ncekcat=mysql_num_rows(mysql_query($cekcat));

	if($ncekcat>0 OR $nrec<>0){
	  echo "Masih ada subcategories didalamnya";
	}else{
	
	  $cekpro="SELECT * FROM tb_catcontent A inner join tb_content_catcontent B on A.id = B.product_id WHERE B.category_id ='".$_GET['id']."'";
	  $ncekpro=mysql_num_rows(mysql_query($cekpro));
	  if($ncekpro>0){
		echo '<div class="notification attention png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Masih ada File di dalam, File Produk harus dihapus terlebih dahulu</div></div>';
	  }else{
		  $csql="DELETE FROM tb_catcontent WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		echo '<div class="notification success png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Data berhasil dihapus</div></div>'; 
	  }
	}
} elseif ($_GET['do']=="delp"){
		  $csql="DELETE FROM tb_catcontent WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		  $csql="DELETE FROM tb_content_catcontent WHERE product_id='".$_GET['id']."'";
		  mysql_query($csql);
		  echo '<div class="notification success png_bg">
					<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
					<div>Data berhasil dihapus</div></div>'; 

}

	$sql="SELECT * FROM tb_catcontent WHERE parent_id='".$path."'";
	$result=mysql_query($sql);
	$nrec=mysql_num_rows($result);
//===================================================== category sudah kosong, maka dimunculkan data product
if($nrec == 0) {
$query_rcat = "SELECT A.name, A.tanggal,A.images,A.images_large, A.oleh, A.viewed, A.status,C.id as catid,A.id, C.name as namacat FROM tb_content A inner join tb_content_catcontent B ON A.id = B.product_id INNER JOIN tb_catcontent C ON B.category_id = C.id WHERE B.category_id='".$path."'";
$rcat = mysql_query($query_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}else{
$query_rcat = "SELECT * FROM tb_catcontent WHERE parent_id='".$path."'";
$rcat = mysql_query($query_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}

// ====================================================
  $sqlcat="SELECT * FROM tb_catcontent WHERE id='$path'";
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
  from tb_catcontent as node
left outer 
  join tb_catcontent as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_catcontent as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_catcontent as up3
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
	  <?php echo "<a href='?mod=viewcatcontent&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewcatcontent&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 
</h3>
</div>

<div class="grid_3">
<p align="right" class="m-right5">
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatcontent'; return false;"></button>
<?php if($nrec == 0 AND $nbaris==0 ){  // jika data yang dimunculkan ada data produk ?> 
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=inscatcontent&amp;path=<?php echo $path; ?>'"></button>
<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inscontent&amp;path=<?php echo $path; ?>'"></button> <!-- tombol utk add artikel -->
<?php }elseif($nbaris>0 AND $nrec>0){ ?>
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=inscatcontent&amp;path=<?php echo $path; ?>'"></button>
<?php  
}elseif($nbaris>0 AND $nrec==0){ ?>
<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inscontent&amp;path=<?php echo $path; ?>'"></button> <!-- tombol utk add artikel -->
<button class="izy_delete south" title="Delete / Hapus yang di cek" id="hapusCek"></button>
<br /><span id="deleteStatus"></span>
<?php  
}
?>


</p>
</div>
<div class="clear"></div>

<table width="98%" class="border1" id="srcproduk">
<tr>
<td width="213">CARI BERITA DISINI</td>
<td width="944">
<form action="?mod=srccontent" method="post">
<input class="txt_srcproduk fleft" type="text" name="content" style="padding:0px 5px;" />
<input class="but_srcproduk fleft" type="submit" value="" />
<div class="clear"></div>
</form>
</td>
</tr>
</table>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height="20">
    <?php if ($nrec >0){?>
		<td width="60%">CATEGORY CONTENT</td> 
        <?php }else if($nrec==0){?> 
		<td width="20%"><input type="checkbox" id="chkTotal" /> CATEGORY CONTENT</td> 
		<td width="60%">CONTENT</td> 
	  <td width="20%">TANGGAL</td>
      <?php } ?>
	  <td></td>
	</tr>

<?php
/*$sqlmcat="select id, name from tb_catcontent";
$qrymcat=mysql_query($sqlmcat);
$nmcat=mysql_num_rows($qrymcat);
$arrcat=array();
$arrno=0;
while($rowmcat=mysql_fetch_array($qrymcat)){
	$arrycat[$arrno]["id"]   = $rowmcat['id']; 
	$arrycat[$arrno]["name"] = $rowmcat['name']; 
	$arrno++;
}*/
				$sql_kategori	= "SELECT * FROM tb_catcontent where parent_id > 0";
				$res_kategori	= mysql_query($sql_kategori);
				$jlh_kategori   = mysql_num_rows($res_kategori);
				$i=0;
				$parent = array();
			while($ds_kategori	= mysql_fetch_array($res_kategori)){
					//echo("<option value='" . $ds_kategori["id"] . "'>" . $ds_kategori["name"] . "</option>");
					//mengambil parent_id dari sub kategori
					if($i==0){
					$parent[$i] = ' where id != '.$ds_kategori['parent_id'];
					}else if ($i>0){
					$parent[$i] = ' and id != '.$ds_kategori['parent_id'];
					}
					$kondisi .= $parent[$i];
		//echo '<option>'.$kondisi.'</option>';
				$i++;
			}
			
			//menampilkan kategori tanpa parent yang memiliki sub katagori
			$sql1 = "select * from tb_catcontent ".$kondisi;
			$qry1 = mysql_query($sql1);
			$nmcat= mysql_num_rows($qry1);
			$arrcat=array();
			$arrno=0;
			while ($row1=mysql_fetch_array($qry1)){
			$arrycat[$arrno]["id"]   = $row1['id']; 
			$arrycat[$arrno]["name"]   = $row1['name']; 

			//echo '<option value="'.$row1['id'].'">'.$row1['name'].'</option>';
				$arrno++;
			}
$silang=0;
while ($baris = mysql_fetch_assoc($rcat)){ 
?>

  <tr class="table-view" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  
  <?php if ($nrec==0){?>
  <td>
  <input type="checkbox" id="<?php echo("chk" . $baris['id']); ?>" class="chkProduct" value="<?php echo($baris['id']); ?>" />
  <select onchange="ubahcatcontent(<?php echo $baris['id']; ?>)" name="ubahcatcontent<?php echo $baris['id']; ?>" id="ubahcatcontent<?php echo $baris['id']; ?>">
  <option value="">Pilih ...</option>
  <?php
  for($u=0; $u<$nmcat; $u++){
	  if($arrycat[$u]['id']==$baris['catid']){
		  $catselected="selected='selected'";
	  }else{
		  $catselected="";
	  }
	  echo "<option $catselected value='".$arrycat[$u]['id']."'>".$arrycat[$u]['name']."</option>";
  }
  ?>
  </select>
  </td>
  <?php } ?>
  <td><span style=" <?php echo $cclass; ?>">
      <?php  	
	  if($nrec>0){ ?>
      <img  title="Folder / Folder" class="izy_cat south" src="images/inventory.png" onclick="window.location = '?mod=viewcatcontent&amp;path=<?php echo $baris['id']; ?>'" align="left" style="cursor:pointer; margin-right:5px;" />
	  <?php } ?>
     <?php echo $row_rcat['name']; ?>
      </span>
	  <span style="cursor:pointer;" onclick="window.location = '?mod=viewcatcontent&amp;path=<?php echo $baris['id']; ?>'"><?php echo $baris['name']; ?> </span>
  </td>
      
 <?php if ($nrec==0){?>
<td><?php echo $baris['tanggal']; ?></td>
<?php } ?>

  <td>
  <div class="fright">
	  <?php if($nrec==0) {?>
      <!--<button class="izy_comment south" title="Comment / Komentar" onclick="window.location = '?mod=viewcomment&amp;idnews=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>-->
	  <?php }else{ ?>
     
      <?php } ?>
      
	  <?php if($nrec==0) {?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcontent&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
	  <?php }else{ ?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatcontent&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
      <?php } ?>


	  <?php if($nrec==0) {?>
     <!-- <button class="izy_move south" title="Move / Pindah" id="<?php // echo $baris['id']; ?>" onclick="movepro('<?php // echo $baris['catid']; ?>','<?php // echo $baris['id']; ?>'); return false;"></button> -->
      <?php }else{ ?>
      
      <?php } ?>

	  <?php if($nrec==0) {?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus2(this.id)"></button>
	  <?php }else{ ?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
      <?php } ?>
      
 </div>
 <div class="clear"></div>
 </td>
 </tr>
<?php }?>
</table>

</div>
<div class="clear"></div>

