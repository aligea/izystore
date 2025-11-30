<?php
require_once("../../koneksi/koneksi.php");
require_once("../../class/module.php");
?>

<script type='text/javascript'>
  $(function() {
    $('.west').tipsy({gravity: 'w'});
    $('.north').tipsy({gravity: 'n'});
    $('.south').tipsy({gravity: 's'});
    $('.east').tipsy({gravity: 'e'});
  });
  
</script>

<script type="text/javascript" >
$(document).ready(function() {
	$("#buttreg").click(function(){
		//alert("bisa");<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" />
		var id    	= <?php echo $_GET['id']; ?>;
		var selcat 	= $('#selcat').attr('value');

		jConfirm('Anda yakin untuk Pindah Kategori Produk?', 'Confirmation Dialog', function(r) {
			if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#buttreg").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updmovecatproducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "id="+id+"& selcat="+selcat,
				success: function(r){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					//alert(r);
					jAlert('Data sudah berhasil dipindah', 'Pesan');
					that.busy('hide');
					window.location="?mod=viewcatproducts";
				}
			});
			}
		});

		return false;
	});
});
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

function cancelcat(id){
	$("#cat"+id).html("");
}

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

<div class="dashboardform">
<form id="simpan" name="simpan" method="post" action="#">
<fieldset class="formcss1">
<p>
Pindah Ke Direktori<br />
<select name="selcat" id="selcat" class="text">
<option  value="0" <?php if($row_reccat['id']=='0'){echo "selected=\"selected\"";} ?>>Parent</option>
<?php /*do { 
	    $ncek=0;
		$cekproduct="SELECT * FROM tb_products A INNER JOIN tb_products_catproducts B ON B.product_id=A.id WHERE B.category_id = '".cegahInject($_GET['id'])."'";
		$qrycekproduct=mysql_query($cekproduct);
		$ncek = mysql_num_rows($qrycekproduct);
?>
<?php if($row_reccat['id']==$_GET['id']){ }else{?>
<option <?php if($ncek > 0){?> <?php } ?> value="<?php echo $row_reccat['id']?>" <?php if($row_reccat['id']==$hasilpilih){ echo "selected=\"selected\"";} ?>><?php echo $row_reccat['name']?></option>
	<?php } ?>
       <?php
		} while ($row_reccat = mysql_fetch_assoc($reccat));
		  $rows = mysql_num_rows($reccat);
		  if($rows > 0) {
			  mysql_data_seek($reccat, 0);
			  $row_reccat = mysql_fetch_assoc($reccat);
		}*/?>
        
  <?php
    $sql = "select * from tb_catproducts where parent_id = '".$_GET['id']."'";
  $qry = mysql_query($sql);
  $jumlah = mysql_num_rows($qry);
	if($jumlah==0){
  	$sql1 = "select * from tb_catproducts where parent_id=0";
	$qry1 = mysql_query($sql1);
	while ($row1=mysql_fetch_array($qry1)){
	$sql = "select count(*) id as jumlah";
		$sql2 = "select a.id, a.name, b.product_id , b.category_id from tb_catproducts as a inner join tb_products_catproducts as b on a.id=b.category_id where b.category_id = '".$row1['id']."'";
		$qry2 = mysql_query($sql2);
		$status = mysql_num_rows($qry2);
		$row2=mysql_fetch_array($qry2);
		if($status==0){//echo '<option value="'.$row1['id'].'">'.$row1['name'].'</option>';
echo '<option value="'.$row1['id'].'">'.$row1['name'].'</option>';			
		}
	}
	}else {?>
    <script language="javascript">jAlert('ditemukan sub category, data tidak dapat dipindah','Perhatian');</script>
    <?php }
  ?>
      </select>
    </p>
<button type="submit" class="izy_move" name="buttreg" id="buttreg" value="Pindah"></button>
<button class="izy_delete" name="cancel" id="cancel" onclick="cancelcat(<?php echo $_GET['id'];?>);"></button>
</fieldset>
</form>
</div>

