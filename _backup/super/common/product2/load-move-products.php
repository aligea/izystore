<?php
session_start();
require("../../koneksi/koneksi.php");
require("../../class/module.php");
?>
<script type="text/javascript" >
$(document).ready(function() {
	$("#buttreg").click(function(){
		var id    	= $('#id').attr('value');
		var selcat 	= $('#selcat').attr('value');
		var nameselcat	= $("#selcat option[value='"+selcat+"']").attr("selected","selected").text();
	
			jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
				if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
				var that = $("#buttreg").busy(); 
				$.ajax({
					type: "POST",
					url: "query/updmoveproducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
					data: "id="+id+"& selcat="+selcat,
					success: function(r){
						//$('form#simpan').hide(function(){$('div.success').fadeIn();});
						$("#catprodname"+id).html(nameselcat);
						jAlert("Sudah berhasil disimpan","Pesan");
						that.busy('hide');
					}
				});
			});
			return false;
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

  $sqlcat="SELECT * FROM tb_catproducts WHERE id='".$_GET['path']."'";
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

<div class="dashboardform">
<form id="simpan" name="simpan" method="post" action="#">
<fieldset class="formcss1">
    <?php echo $row_caricat['name']; ?> - Pindah Ke Direktori<br />
	<input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>" />
    <p>
    <select name="selcat" id="selcat" class="text">
    <option value="">Pilih ...</option>
	<?php /*do { ?>
    <?php if($row_reccat['id']==$_GET['id']){ }else{?>
    <option value="<?php echo $row_reccat['id']?>"<?php if($row_reccat['id']==$hasilpilih){echo "selected=\"selected\"";} ?>><?php echo $row_reccat['name']?></option>
	<?php } ?>
    <?php
		} while ($row_reccat = mysql_fetch_assoc($reccat));
		  $rows = mysql_num_rows($reccat);
		  if($rows > 0) {
			  mysql_data_seek($reccat, 0);
			  $row_reccat = mysql_fetch_assoc($reccat);
	}*/?>
    
    <?php
  	$sql1 = "select * from tb_catproducts";
	$qry1 = mysql_query($sql1);
	while ($row1=mysql_fetch_array($qry1)){
		$sql2 = "select a.id, a.name, b.product_id , b.category_id from tb_catproducts as a inner join tb_products_catproducts as b on a.id=b.category_id where b.category_id = '".$row1['id']."'";
		$qry2 = mysql_query($sql2);
		$status = mysql_num_rows($qry2);
		$row2=mysql_fetch_array($qry2);
		if($status>0){echo '<option value="'.$row1['id'].'">'.$row1['name'].'</option>';}
	}
	?>
    </select>
    </p>
    <input type="hidden" name="dtglreg" value="<?php echo date("Y-m-d"); ?>" />    
	<button class="izy_submit tombol" type="submit" name="buttreg" id="buttreg" value="Pindah"></button>
	<button class="izy_delete" onclick="cancelpro(<?php echo cegahInject($_GET['id']); ?>); return false;" type="submit" value="Pindah"></button>
    </fieldset>
  </form>
</div>

