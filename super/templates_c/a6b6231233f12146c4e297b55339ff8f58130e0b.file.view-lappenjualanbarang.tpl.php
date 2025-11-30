<?php /* Smarty version Smarty-3.0.8, created on 2015-11-09 13:02:46
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/lappenjualanbarang/view-lappenjualanbarang.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1080756403706ce6990-40110819%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a6b6231233f12146c4e297b55339ff8f58130e0b' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/lappenjualanbarang/view-lappenjualanbarang.tpl',
      1 => 1447048874,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1080756403706ce6990-40110819',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<h3 class="heading">Laporan Penjualan Barang <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/loader.gif" id="loader" style="display:none;" /></h3>
<form name="frmlaporan" id="frmlaporan"  method="post" action="javascript:return false;" class="form-inline" >
<input type="hidden" id="type" name="type" value="1" />

        	<input type="text" class="datepicker" name="tglmulai" id="tglmulai" title="Tanggal mulai" placeholder="Tgl.Mulai (dd-mm-yyyy)" value="01-<?php echo date('m-Y');?>
" style="width:150px;"  />
            <a class="btn btn-small" onclick="$('#tglmulai').focus();"><i class="splashy-calendar_day"></i></a>
            |
        	<input type="text" class="datepicker" name="tglakhir" id="tglakhir" title="Tanggal akhir" placeholder="Tgl.Mulai (dd-mm-yyyy)" value="<?php echo date('t-m-Y');?>
" style="width:150px;"  />
            <a class="btn btn-small" onclick="$('#tglakhir').focus();"><i class="splashy-calendar_day"></i></a>

<select name="jenis_status" id="jenis_status" class="form-control">
<option value="1">Hanya transaksi berstatus Done</option>
<option value="0">Semua transaksi, kecuali berstatus Rejected</option>
</select>

<button type="button" class="btn" title="Search" onclick="fetchLaporan(1);"><i class="splashy-zoom"></i></button> 
<button type="button" class="btn" title="Print" onclick="printLaporan(1);"><i class="splashy-printer"></i></button>
<a href="javascript:exportdata();" title="Export to Excel" class="btn"><i class="splashy-document_a4_download"></i> Export this to xls</a>
         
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