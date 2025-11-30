<script type="text/javascript" >
$(document).ready(function() {
SubmittingForm=function() { // 1. Buat Validasi 
		var selpages	    = $('#selcat').attr('value');
		var path	     	= $('#path').attr('value');
		var idnav	     	= $('#idnav').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#buttreg").busy(); 
		$.ajax({
			type: "POST",
			url: "query/movenav.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "path="+ path+"& idnav="+idnav+"& selpages="+selpages,
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				ClearContent();
				that.busy('hide');
			}
		});
		});
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
});


function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
});

</script>
<?php
$query_reccat = "SELECT * FROM tb_menu_top";
$reccat = mysql_query($query_reccat) or die(mysql_error());
$row_reccat = mysql_fetch_assoc($reccat);
$totalRows_reccat = mysql_num_rows($reccat);

$colname_caricat = "-1";
if (isset($_GET['id'])) {
  $colname_caricat = $_GET['id'];
}

if($_POST['selcat']==""){
	$hasilpilih=$_GET['path'];
}else{
	$hasilpilih=$_POST['selcat'];
}
$query_caricat = "SELECT * FROM tb_menu_sub A INNER JOIN tb_menu_link B ON B.product_id=A.id WHERE id = '" . $_GET['id'] ."'";
$caricat = mysql_query($query_caricat) or die(mysql_error());
$row_caricat = mysql_fetch_assoc($caricat);
$totalRows_caricat = mysql_num_rows($caricat);

  $sqlcat="SELECT * FROM tb_menu_top WHERE id='".$_GET['path']."'";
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
WHERE node.id='".$_GET['path']."'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Pindah  Menu</h3>
</div>

<div class="grid_2">
<p align="right">
<button type="submit" class="izy_move" name="buttreg" id="buttreg" value="Pindah"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewnav&path=0'; return false;"></button>
</p>
</div>
<div class="clear"></div>


    <fieldset>
    <p>
      <input type="hidden" id="path" name="path" value="<?php echo $_GET['path']; ?>" />
      <input type="hidden" id="idnav" name="idnav" value="<?php echo $_GET['id']; ?>" />
	  <?php echo "<a href='?mod=viewmenu_sub&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewmenu_sub&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewmenu_sub&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewmenu_sub&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewmenu_sub&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo $row_bread['node_name']; } ?> 
    </p>
    
    <p>
    <h3><?php echo $row_caricat['name']; ?></h3>
    </p>
    <p>
    Pindah Ke Direktori
    <select name="selcat" id="selcat" style="width:98%">
    <option value="0">-- Parent --</option>
	<?php do { ?>
    <?php if($row_reccat['id']==$_GET['id']){ }else{?>
    <option value="<?php echo $row_reccat['id']?>"<?php if($row_reccat['id']==$hasilpilih){echo "selected=\"selected\"";} ?>><?php echo $row_reccat['name']?></option>
	<?php } ?>
    <?php
		} while ($row_reccat = mysql_fetch_assoc($reccat));
		  $rows = mysql_num_rows($reccat);
		  if($rows > 0) {
			  mysql_data_seek($reccat, 0);
			  $row_reccat = mysql_fetch_assoc($reccat);
	}?>
    </select>
    </fieldset>

  </form>
</div>
<div class="clear"></div>

