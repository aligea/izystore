<?php /* Smarty version Smarty-3.0.8, created on 2016-03-23 19:31:26
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/lappenjualanbarang/view-lappenjualanbarang.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2386456f28c9e63da28-63796780%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0e9860929c2b6d675f8ff3673dacc57651ea544a' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/lappenjualanbarang/view-lappenjualanbarang.tpl',
      1 => 1451359556,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2386456f28c9e63da28-63796780',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Laporan Penjualan Barang</h3>
</div>

<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
<div class="row">
<div class="col-md-8" align="left"> 
	<div class="row">

      <div class="col-md-4">
        <div class="input-group">
          <input type="text" class="favico form-control datepicker" id="tglmulai" title="Tanggal mulai" id="tglmulai" name="tglmulai" placeholder="Tgl.Mulai (dd-mm-yyyy)">
          <span class="input-group-btn">
            <a onclick="$('#tglmulai').focus();" class="btn btn-default"><i class="fa fa-calendar"></i></a>
          </span>
        </div>
      </div>

      <div class="col-md-4">
        <div class="input-group">
          <input type="text" class="favico form-control datepicker" id="tglakhir" title="Tanggal akhir" id="tglakhir" name="tglakhir" placeholder="Tgl.Akhir (dd-mm-yyyy)">
          <span class="input-group-btn">
            <a onclick="$('#tglakhir').focus();" class="btn btn-default"><i class="fa fa-calendar"></i></a>
          </span>
        </div>
      </div>

      <div class="col-md-4">
		<select name="jenis_status" id="jenis_status" class="form-control">
			<option value="1">Hanya transaksi berstatus Done</option>
			<option value="0">Semua transaksi, kecuali berstatus Rejected</option>
		</select>
	  </div>

	</div>   
</div>
<div class="col-md-4" align="left"> 
	<div class="row">
		<div class="col-md-12">

		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<button type="button" class="btn btn-default" title="Search" onclick="fetchLaporan(1);"><i class="fa fa-search"></i></button> 
			<button type="button" class="btn btn-default" title="Print" onclick="printLaporan(1);"><i class="fa fa-print"></i></button>
	  		<a class="btn btn-default" title="Export to Excel" href="javascript:exportdata();">
	    		<i class="fa fa-file-excel-o"></i> Export this to xls
	    	</a>		  
		</div>
	</div>
</div>
</div>

</form>

<div class="table-responsive" id="viewdata" style="margin-top:20px;"></div>


<script>
function fetchLaporan(){
var res = $('#tglmulai').val().split('-');
var tgl = parseInt(res[0]);
if(tgl != 1){
  alert('Tanggal mulai harus diisi dengan awal bulan');
  return false;
}
	$.ajax({
		url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lappenjualanbarang/fetch',
		type : 'GET',
		data : $('#frmlaporan').serialize(),
		beforeSend : function(){
			$('#loader').show();
		},
		complete : function(){
			$('#loader').hide();
		},
		success : function(response){
			$('#viewdata').html(response);
		}
	});
}
function printLaporan(id) {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lappenjualanbarang/print?'+$('#frmlaporan').serialize();
	var title = 'Cetak Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lappenjualanbarang/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}


</script>