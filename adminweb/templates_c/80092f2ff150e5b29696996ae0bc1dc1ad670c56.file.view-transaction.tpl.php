<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 16:08:29
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/transaction/view-transaction.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2583956824d8d9bb8c3-95695887%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '80092f2ff150e5b29696996ae0bc1dc1ad670c56' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/transaction/view-transaction.tpl',
      1 => 1451380102,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2583956824d8d9bb8c3-95695887',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Transaction</h3>
</div>

<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
<div class="row">
<div class="col-md-5" align="left"> 
	<div class="row">
		<div class="col-md-4">
			<select onchange="izydata(1)" class="form-control" id="jenis" name="jenis">
               <option value="summary">Lihat ringkasan</option>
               <option value="detail">Lihat Detail</option>
            </select>
		</div>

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

	</div>   
</div>
<div class="col-md-7" align="right"> 
	<div class="row">
		<div class="col-md-12">

		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
	  		<a class="btn btn-default" title="Export to Excel" href="javascript:exportdata();">
	    		<i class="splashy-document_a4_download"></i> Export this to xls
	    	</a>		  <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button>
		  <button type="button" class="btn btn-warning" title="Edit - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-pencil"></i></button>
		  <button type="button" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-trash-o"></i></button>
		</div>
	</div>
</div>
</div>

  <div class="row">
    <div class="col-md-6">
    	<div class="row">
              <div class="col-md-4">
			      <select name="jumlahbaris" id="jumlahbaris" class="form-control input-100">
			        <option selected="selected" value="25">25</option>
			        <option value="50">50</option>
			        <option value="100">100</option>
			        <option value="150">150</option>
			        <option value="300">300</option>
			        <option value="500">500</option>
			        <option value="1000">1000</option>
			      </select>
			  </div>

		     <div class="col-md-8">
	            <select name="filter_status" class="form-control" id="filter_status" title="Pilih Filter Status" onchange="izydata(0)">
	              <option value="">--Semua Status Transaksi</option>
	              <option value="pending">Pending</option>
	              <option value="processing">Processing</option>
	              <option value="confirm">Confirm</option>
	              <option value="done">Done</option>
	              <option value="rejected">Rejected</option>
	            </select>
			</div>
    	</div>
    </div>
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-4">
	      <select name="pilihfilter" class="form-control" id="pilihfilter">
	          <option value="" selected="selected">--Pilih Filter--</option>
	          <option value="A.nofak">Nofak</option>
	          <option value="A.username">Username/email</option>
	      </select>
        </div>
        <div class="col-md-8">
      <div class="input-group">
      <input name="cari" type="text" id="cari" class="form-control" placeholder="Pilih lalu ketik disini...">
      <span class="input-group-btn">
      	<button type="submit" class="btn btn-default" title="Search" onclick="izydata(1);return false"><i class="fa fa-search"></i></button>
        <button type="button" class="btn btn-info" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="fa fa-refresh"></i></button>
      </span>
      </div>
        </div>
      </div>
    </div>
  </div>

    <div class="table-responsive">
    <table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldata">
      <thead id="head1">
        <tr>
          	<th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
            <th>Tanggal</th>
            <th>Nofak</th>
            <th>Username</th>
            <th>Kota</th>
            <th>Pengiriman</th>
            <th>Total</th>
            <th>Status</th>
          	<th style="width:100px;" >Action</th>
        </tr>
      </thead>
      <tbody id="barisnomor1">
      </tbody>
    </table>
  </div>

  <div class="row">
    <div class="col-md-6"><div class="form-control">Total : <span id="jumlahdata">0</span> records</div></div>
    <div class="col-md-6" align="right">
      <button class="btn btn-gebo" name="butfirst" id="butfirst">First</button>
      <button name="butprev" id="butprev" class="btn btn-gebo">Previous</button>
      Page
      <input type="text" name="halaman" id="halaman" class="input-100 form-control" value="1" />
      / <span class="jumlahhalaman">1</span>
      <button class="btn btn-gebo" name="butnext" id="butnext">Next</button>
      <button name="butlast" id="butlast" class="btn btn-gebo">Last</button>
    </div>
  </div>

</form>


<script type="text/javascript">
$(document).ready(function() {

$('.datepicker').datepicker({
	dateFormat : "dd-mm-yy",
	altFormat: "yy-mm-dd"
});

$('#category').trigger('chosen:update');
$('#category').change(izydata);
	izydata(0);
	$("#butnext").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		tambahhalaman = parseInt($("#halaman").val()) + 1;
		$("#halaman").val(tambahhalaman);

		if (jumlahhalaman == tambahhalaman) {
			$("#butnext").attr("disabled", "disabled");
			$("#butlast").attr("disabled", "disabled");
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		} else {
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butprev").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		kuranghalaman = parseInt($("#halaman").val()) - 1;
		$("#halaman").val(kuranghalaman);

		if (kuranghalaman == 1) {
			$("#butprev").attr("disabled", "disabled");
			$("#butfirst").attr("disabled", "disabled");
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		} else {
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butfirst").click(function() {
		$("#halaman").val("1");
		$("#butfirst").attr("disabled", "disabled");
		$("#butprev").attr("disabled", "disabled");
		$("#butnext").removeAttr("disabled", "disabled");
		$("#butlast").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#butlast").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		$("#halaman").val(jumlahhalaman);
		$("#butnext").attr("disabled", "disabled");
		$("#butlast").attr("disabled", "disabled");
		$("#butfirst").removeAttr("disabled", "disabled");
		$("#butprev").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#jumlahbaris").change(function() {
		no = $("#jumlahbaris").val();
		izydata(0);
		return false;
	});


	$('#jenis').on('change', function(){
	  var jenis = $('#jenis').val();
	  var option = '<option value="" selected="selected">Pilih Filter</option><option value="A.nofak">Nofak</option><option value="A.email">Username/email</option>';
	  if(jenis == 'detail'){
	    option += '<option value="C.name">Nama Barang</option>';
	  }
	  $('#pilihfilter').html(option);
	});

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/data",
		data : myData,
		datatype : "json",
		beforeSend : function(){
		  $("#loader").fadeIn("fast");
		},
		complete : function(){
		  $("#loader").fadeOut("fast");
		},
		success : function(r) {	
			

			var json = jQuery.parseJSON(r);

			// Heading
			$('#head1').html('');
			var heading;
			if($('#jenis').val() == 'summary'){
				heading = ['<input id="checkall-baris" type="checkbox" onchange="$(\'.check-baris\').prop(\'checked\', $(this).prop(\'checked\'));">', 'Tgl.', 'Nofak', 'Email', 'Kota', 'Pengiriman', 'Total', 'Status', 'Action'];
			}else{
				heading = ['<input id="checkall-baris" type="checkbox" onchange="$(\'.check-baris\').prop(\'checked\', $(this).prop(\'checked\'));">', 'Tgl.', 'Nofak', 'Email', 'Nama Barang', 'Qty', 'Total Harga', 'Status'];
			}
			var tr = document.createElement('tr');
			$.each(heading, function(key, value){
				tr.innerHTML += '<th>'+value+'</th>';
			});
			$('#head1').append(tr);

			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					// action += ' <a href="javascript:viewThis('+ item.id +')" class="sepV_a" title="Lihat"><i class="icon-eye-open"></i></a> ';
					// action += ' <a href="javascript:printThis('+ item.id +')" class="sepV_a" title="Lihat"><i class="icon-print"></i></a> ';
					action += ' <a title="Lihat" href="javascript:viewThis('+item.id+')" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a> ';
					action += ' <a title="Print" href="javascript:printThis('+item.id+')" class="btn btn-default btn-xs"><i class="fa fa-print"></i></a> ';
					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a> ';
					//action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="sepV_a"><i class="icon-trash"></i></a> ';
					
					
					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					if($('#jenis').val() == 'summary'){
						var cmbElm = document.createElement('select');
						cmbElm.id = 'status_'+item.id;
						cmbElm.class = 'form-control';
						cmbElm.innerHTML += '<option value="pending">Pending</option>';
						cmbElm.innerHTML += '<option value="processing">Processing</option>';
						cmbElm.innerHTML += '<option value="confirm">Confirm</option>';
						cmbElm.innerHTML += '<option value="done">Done</option>';
						cmbElm.innerHTML += '<option value="rejected">Rejected</option>';
						$(cmbElm).addClass('status_transaksi');
						$(cmbElm).css({
							'width':'auto'
						});
						$(cmbElm).attr('data-id', item.id);
						$(cmbElm).attr('status-awal', item.status);
						cmbElm.value = item.status;
						
						field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
						field += '<td>'+item.tanggal+'</td>';
						field += '<td>'+item.nofak+'</td>';
						field += '<td>'+item.email+'</td>';
						field += '<td>'+item.kota+'</td>';
						field += '<td>'+item.kulirservice+'</td>';
						field += '<td style="text-align:right;">'+numeral(item.grandtotal).format('0,0')+'</td>';
						field += '<td>'+cmbElm.outerHTML+'</td>';
						field += '<td style="text-align:right;">'+action+'</td>';
					}else{
						field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
						field += '<td>'+item.tanggal+'</td>';
						field += '<td>'+item.nofak+'</td>';
						field += '<td>'+item.email+'</td>';
						field += '<td>'+item.nama_barang+'</td>';
						field += '<td style="text-align:right;">'+numeral(item.qty).format('0,0')+'</td>';
						field += '<td style="text-align:right;">'+numeral(item.totalharga).format('0,0')+'</td>';
						field += '<td style="text-align:right;">'+item.status+'</td>';
					}
					
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					$('#status_'+item.id).change(updateStatus);
					$('#status_'+item.id).val(item.status);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="9" style="text-align:center;">No available data.</td></tr>');
			}

			// Pagination
			$(".jumlahhalaman").html(json.datasetting.jumlahhalaman);
			$("#jumlahdata").html(json.datasetting.jumlahdata);
			if (parseInt(json.datasetting.jumlahhalaman) <= 1 || parseInt(json.datasetting.jumlahhalaman) == parseInt($("#halaman").val())) {
				$("#butnext").attr("disabled", "disabled");
				$("#butlast").attr("disabled", "disabled");
			} else {
				$("#butnext").removeAttr("disabled");
				$("#butlast").removeAttr("disabled");
			}
			if (parseInt($("#halaman").val()) == 1) {
				$("#butprev").attr("disabled", "disabled");
				$("#butfirst").attr("disabled", "disabled");
			} else {
				$("#butprev").removeAttr("disabled");
				$("#butfirst").removeAttr("disabled");
			}
		}
	});
}

function updateStatus(){
	var id = $(this).attr('data-id');
	var status = $(this).val();
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/update-status',
	  data : {
	    'id' : id,
		'status' : status,
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.parseJSON(response);
		if(result.status == 'berhasil'){
		  toastr["success"](result.message);
		}else{
		  toastr["error"](result.message);
		}
	  }
	});
}

function hapusdata(id) {
	var konfirm = confirm('Yakin hapus data ini?');
	if(!konfirm) return;
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/query-delete',
	  data : {
	    'id' : id
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  $('#baris_'+id).slideUp();
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	  
	  
	});
}

function tambahdata() {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/add', 'Add Transaction');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/edit/'+id, 'Edit Transaction');
}
function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/export?" + $('#frmpage').serialize() + "&namafile=" + namafile;
  }
}
function viewThis(id) {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/detail/'+id;
	var title = 'Lihat Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	//popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}
function printThis(id) {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/print/'+id;
	var title = 'Print Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

</script> 