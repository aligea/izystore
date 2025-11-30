<script type="text/javascript" >
$(document).ready(function() {
// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id    	= <?php echo $_GET['id']; ?>;
	var selcat 	= $('#selcat').attr('value');

		jConfirm('Anda yakin untuk Pindah Kategori Produk?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#buttreg").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updmovecatproducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id+"& selcat="+selcat,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil dipindah', 'Pesan');
				that.busy('hide');
				window.location="?mod=viewcatproducts&id=<?php echo $_GET['id']; ?>&path=<?php echo $_GET['path']; ?>";
			}
		});
		});
	return false;
}
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            category: {
                required: true,
                rangelength: [2, 25]
            },
			keterangan: {
                required: true,
            },
},
        messages: {
            category: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
                required: "Perlu diisi",
            },
		}
});
});



function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}


</script>


<?php
$query_reccat = "SELECT * FROM tb_catproducts";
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
$query_caricat = "SELECT * FROM tb_products A INNER JOIN tb_products_catproducts B ON B.product_id=A.id WHERE id = '" . $_GET['id'] ."'";
$caricat = mysql_query($query_caricat) or die(mysql_error());
$row_caricat = mysql_fetch_assoc($caricat);
$totalRows_caricat = mysql_num_rows($caricat);

  $sqlcat="SELECT * FROM tb_catproducts WHERE id='".$_GET['id']."'";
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
  from tb_catproducts as node
left outer 
  join tb_catproducts as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_catproducts as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_catproducts as up3
    on up3.id = up2.parent_id
WHERE node.id='".$_GET['path']."'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_13 alpha m-left10">
<h3>Pindah Kategori Produk</h3>
</div>

<div class="grid_3">
<p align="right">
<button type="submit" class="izy_move" name="buttreg" id="buttreg" value="Pindah"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatproducts'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
    <p>
	  <?php echo "<a href='?mod=viewcatproducts&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewcatproducts&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo $row_bread['node_name']; } ?> 
    </p>

    <p>
    <h3><?php echo $namacat['name']; ?></h3>
    </p>
    <p>
    Pindah Ke Direktori
    <select name="selcat" id="selcat">
    <option  value="0" <?php if($row_reccat['id']=='0'){echo "selected=\"selected\"";} ?>>Parent</option>
	<?php do { 
	    $ncek=0;
		$cekproduct="SELECT * FROM tb_products A INNER JOIN tb_products_catproducts B ON B.product_id=A.id WHERE B.category_id = '".$row_reccat['id']."'";
		$qrycekproduct=mysql_query($cekproduct);
		$ncek = mysql_num_rows($qrycekproduct);
	?>
	<?php if($row_reccat['id']==$_GET['id']){ }else{?>
   <option <?php if($ncek > 0){?> disabled="disabled"<?php } ?> value="<?php echo $row_reccat['id']?>" <?php if($row_reccat['id']==$hasilpilih){ echo "selected=\"selected\"";} ?>><?php echo $row_reccat['name']?></option>
	<?php } ?>
       <?php
		} while ($row_reccat = mysql_fetch_assoc($reccat));
		  $rows = mysql_num_rows($reccat);
		  if($rows > 0) {
			  mysql_data_seek($reccat, 0);
			  $row_reccat = mysql_fetch_assoc($reccat);
		}?>
      </select>
    </p>
</fieldset>
</form>
</div>
<div class="clear"></div>

