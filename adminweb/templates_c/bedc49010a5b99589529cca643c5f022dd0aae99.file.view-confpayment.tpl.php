<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 12:30:41
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/confpayment/view-confpayment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:697856821a81bbd545-34246712%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bedc49010a5b99589529cca643c5f022dd0aae99' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/confpayment/view-confpayment.tpl',
      1 => 1451282744,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '697856821a81bbd545-34246712',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Payment Confirmation</h3>
</div>

<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
<div class="row">
<div class="col-md-4" align="left"> 
	<div class="row">
		<div class="col-md-8">
	        <select id="status" name="status" class="form-control">
	          <option value="">--Status Pembayaran--</option>
	            <option value="1">Terkonfirmasi</option>
	            <option value="0">Belum dikonfirmasi</option>
	            <option value="2">Ditolak</option>
	        </select>
		</div>
	</div>   
</div>
<div class="col-md-8" align="right">
	<div class="row">
		<div class="col-md-12">
		  <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button>
		  <button type="button" class="btn btn-warning" title="Edit - Centang salah satu data lalu klik tombol ini."  onclick="editSelectedItems()" ><i class="fa fa-pencil"></i></button>
		  <button type="button" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." onclick="deleteSelectedItems()" ><i class="fa fa-trash-o"></i></button>
		</div>
	</div>
</div>
</div>

  <div class="row">
    <div class="col-md-6">
      <select name="jumlahbaris" id="jumlahbaris" class="form-control input-100">
        <option value="25" selected="selected">25</option>
        <option value="50">50</option>
        <option value="150">150</option>
      </select>
    </div>
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-4">
	      	<select name="pilihfilter" class="form-control" id="pilihfilter">
                <option value="" selected="selected">Pilih Filter</option>
                <option value="A.inv_no">Invoice Number</option>
                <option value="A.email">Email</option>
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
            <th>No Fak.</th>
            <th>Email</th>
            <th>Tanggal</th>
            <th>No. Rek.</th>
            <th>Bank</th>
            <th>Bank Tujuan</th>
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

<!-- ========================== -->
<!-- <div class="row-fluid">
    <div class="span12">
        <h3 class="heading">PAYMENT CONFIRMATION <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/loader.gif" id="loader" style="display:" /></h3>
        <div id="dt_a_wrapper" class="dataTables_wrapper form-inline" role="grid">
            <form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
            	<div class="row-fluid">
                  <div class="span12">
                        <select id="status" name="status" class="">
                          <option value="">--Status Pembayaran--</option>
                            <option value="1">Terkonfirmasi</option>
                            <option value="0">Belum dikonfirmasi</option>
                            <option value="2">Ditolak</option>
                        </select>
                  </div>
                </div>
                <div class="row-fluid">
                    <div class="span6">
                        <select name="jumlahbaris" size="1" id="jumlahbaris" class="input-small">
                            <option value="25" selected="selected">25</option>
                            <option value="50">50</option>
                            <option value="150">150</option>
                        </select>
                    </div>

                    <div class="span6" align="right">
                        <select name="pilihfilter" class="span3" id="pilihfilter">
                            <option value="" selected="selected">Pilih Filter</option>
                            <option value="A.inv_no">Invoice Number</option>
                            <option value="A.email">Email</option>

                        </select>
                        <input name="cari" type="text" id="cari" aria-controls="dt_a">
                        <button class="btn" title="Search" onclick="izydata(1);return false"><i class="splashy-zoom"></i></button>
                        <button class="btn" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="splashy-refresh"></i></button>
                        <button class="btn" title="Add" data-toggle='modal' data-backdrop='static'  onclick="tambahdata()" ><i class="splashy-add"></i></button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldata">
                        <thead id="head1">
                            <tr>
                                <th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
                               <th>No Fak.</th>
                                <th>Email</th>
                                <th>Tanggal</th>
                                <th>No. Rek.</th>
                                <th>Bank</th>
                                <th>Bank Tujuan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th style="width:100px;" >Action</th>
                            </tr>
                        </thead>
                        <tbody id="barisnomor1"></tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="span6">Total : <span id="jumlahdata">0</span> records</div>
                    <div class="span6" align="right">
                        <button class="btn btn-gebo" name="butfirst" id="butfirst">First</button> <button name="butprev" id="butprev" class="btn btn-gebo">Previous</button>
                        Page <input type="text" name="halaman" id="halaman" class="input-mini" value="1" /> / <span class="jumlahhalaman">1</span>
                        <button class="btn btn-gebo" name="butnext" id="butnext">Next</button> <button name="butlast" id="butlast" class="btn btn-gebo">Last</button>

                    </div>
                </div>        
            </form>
        </div>
    </div>
</div> -->

<script type="text/javascript">
$(document).ready(function() {
$('#status').trigger('chosen:update');
$('#status').change(izydata);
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

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/data",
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

			// Heading -- no need heading

			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					var status = '';
					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a> ';

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.inv_no+'</td>';
					field += '<td>'+item.email+'</td>';
					field += '<td>'+item.tanggal+'</td>';
					field += '<td>' + item.no_rekening + '</td>';
					field += '<td>' + item.bank + '</td>';
					field += '<td>' + item.rekening_tujuan + '</td>';
					field += '<td> Rp. ' + item.total + '</td>';
					if (item.status == 1) {
					    status = "Terkonfirmasi";
					}else if (item.status == 2) {
						status = "Ditolak";
					}else{
						status = "Belum dikonfirmasi"
					}
					field += '<td>' + status + '</td>';
					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="10" style="text-align:center;">No available data.</td></tr>');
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


function hapusdata(id) {
	var konfirm = confirm('Yakin hapus data ini?');
	if(!konfirm) return;
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/query-delete',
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
/confpayment/add', 'Add User');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/edit/'+id, 'Edit User');
}

</script>
