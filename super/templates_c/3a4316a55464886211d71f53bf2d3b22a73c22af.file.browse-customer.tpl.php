<?php /* Smarty version Smarty-3.0.8, created on 2015-11-25 12:44:13
         compiled from "modules/customer/browse-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:754356554aad318985-20425984%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3a4316a55464886211d71f53bf2d3b22a73c22af' => 
    array (
      0 => 'modules/customer/browse-customer.tpl',
      1 => 1448430249,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '754356554aad318985-20425984',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="row-fluid">
    <div class="span12">
        <h3 class="heading">CUSTOMERS <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/loader.gif" id="loaderCustomer" style="display:" /></h3>
        <div id="dt_a_wrapper" class="dataTables_wrapper form-inline" role="grid">
            <form name="frmpageCustomer" id="frmpageCustomer"  method="post" action="javascript:return false;" >
                <div class="row-fluid">
                    <div class="span6">
                        <select name="jumlahbaris" size="1" id="jumlahbarisCustomer" class="input-small">
                            <option value="25" selected="selected">25</option>
                            <option value="50">50</option>
                            <option value="150">150</option>
                        </select>
                    </div>

                    <div class="span6" align="right">
                        <select name="pilihfilter" class="span3" id="pilihfilterCustomer">
                            <option value="" selected="selected">Pilih Filter</option>
                            <option value="username">Username</option>
                            <option value="nama">Nama</option>
                            <option value="kota">Kota</option>
                        </select>
                        <input name="cari" type="text" id="cari" aria-controls="dt_a">
                        <button class="btn" title="Search" onclick="izydataCustomer(1);return false"><i class="splashy-zoom"></i></button>
                        <button class="btn" title="Refresh" onclick="$('#pilihfilterCustomer').val('');$('#cari').val('');izydataCustomer(1);return false;" ><i class="splashy-refresh"></i></button>
                    	
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldataCustomer">
                        <thead id="head1">
                            <tr>
                                <th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Kota</th>
                                <th style="width:100px;" >Action</th>
                            </tr>
                        </thead>
                        <tbody id="barisnomor1"></tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="span6">Total : <span id="jumlahdata">0</span> records</div>
                    <div class="span6" align="right">
                        <button class="btn btn-gebo" name="butfirstCustomer" id="butfirstCustomer">First</button>
                        <button name="butprevCustomer" id="butprevCustomer" class="btn btn-gebo">Previous</button>
                        Page <input type="text" name="halaman" id="halaman" class="input-mini" value="1" /> / <span class="jumlahhalamanCustomer">1</span>
                        <button class="btn btn-gebo" name="butnextCustomer" id="butnextCustomer">Next</button> 
                        <button name="butlast" id="butlastCustomer" class="btn btn-gebo">Last</button>

                    </div>
                </div>        
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
$('#category').trigger('chosen:update');
$('#category').change(izydataCustomer);
	izydataCustomer(0);
	$("#butnextCustomer").click(function() {
		jumlahhalamanCustomer = parseInt($(".jumlahhalamanCustomer").text());
		tambahhalamanCustomer = parseInt($("#halaman").val()) + 1;
		$("#halaman").val(tambahhalamanCustomer);

		if (jumlahhalamanCustomer == tambahhalamanCustomer) {
			$("#butnextCustomer").attr("disabled", "disabled");
			$("#butlastCustomer").attr("disabled", "disabled");
			$("#butprevCustomer").removeAttr("disabled", "disabled");
			$("#butfirstCustomer").removeAttr("disabled", "disabled");
		} else {
			$("#butprevCustomer").removeAttr("disabled", "disabled");
			$("#butfirstCustomer").removeAttr("disabled", "disabled");
		}
		izydataCustomer(1);
		return false;
	});

	$("#butprevCustomer").click(function() {
		jumlahhalamanCustomer = parseInt($(".jumlahhalamanCustomer").text());
		kuranghalamanCustomer = parseInt($("#halaman").val()) - 1;
		$("#halaman").val(kuranghalamanCustomer);

		if (kuranghalamanCustomer == 1) {
			$("#butprevCustomer").attr("disabled", "disabled");
			$("#butfirstCustomer").attr("disabled", "disabled");
			$("#butnextCustomer").removeAttr("disabled", "disabled");
			$("#butlastCustomer").removeAttr("disabled", "disabled");
		} else {
			$("#butnextCustomer").removeAttr("disabled", "disabled");
			$("#butlastCustomer").removeAttr("disabled", "disabled");
		}
		izydataCustomer(1);
		return false;
	});

	$("#butfirstCustomer").click(function() {
		$("#halaman").val("1");
		$("#butfirstCustomer").attr("disabled", "disabled");
		$("#butprevCustomer").attr("disabled", "disabled");
		$("#butnextCustomer").removeAttr("disabled", "disabled");
		$("#butlastCustomer").removeAttr("disabled", "disabled");
		izydataCustomer(1);
		return false;
	});

	$("#butlastCustomer").click(function() {
		jumlahhalamanCustomer = parseInt($(".jumlahhalamanCustomer").text());
		$("#halaman").val(jumlahhalamanCustomer);
		$("#butnextCustomer").attr("disabled", "disabled");
		$("#butlastCustomer").attr("disabled", "disabled");
		$("#butfirstCustomer").removeAttr("disabled", "disabled");
		$("#butprevCustomer").removeAttr("disabled", "disabled");
		izydataCustomer(1);
		return false;
	});

	$("#jumlahbarisCustomer").change(function() {
		no = $("#jumlahbarisCustomer").val();
		izydataCustomer(0);
		return false;
	});

});

function izydataCustomer(id) {
	var myData = $('#frmpageCustomer').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/data",
		data : myData,
		datatype : "json",
		beforeSend : function(){
		  $("#loaderCustomer").fadeIn("fast");
		},
		complete : function(){
		  $("#loaderCustomer").fadeOut("fast");
		},
		success : function(r) {	
			

			var json = jQuery.parseJSON(r);

			// Heading -- no need heading

			// Data
			$("#tabeldataCustomer tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
				
					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.username+'</td>';
					field += '<td>'+item.nama+'</td>';
					field += '<td>'+item.kota+'</td>';
					field += '<td><button type="button" class="btn btn-default" onclick="fetchCustomer('+item.id+',\''+item.username+'\')">Pilih</button></td>';
					var tr2 = "</tr>";

					$("#tabeldataCustomer tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldataCustomer tbody").append('<tr><td colspan="5" style="text-align:center;">No available data.</td></tr>');
			}

			// Pagination
			$(".jumlahhalamanCustomer").html(json.datasetting.jumlahhalamanCustomer);
			$("#jumlahdata").html(json.datasetting.jumlahdata);
			if (parseInt(json.datasetting.jumlahhalamanCustomer) <= 1 || parseInt(json.datasetting.jumlahhalamanCustomer) == parseInt($("#halaman").val())) {
				$("#butnextCustomer").attr("disabled", "disabled");
				$("#butlastCustomer").attr("disabled", "disabled");
			} else {
				$("#butnextCustomer").removeAttr("disabled");
				$("#butlastCustomer").removeAttr("disabled");
			}
			if (parseInt($("#halaman").val()) == 1) {
				$("#butprevCustomer").attr("disabled", "disabled");
				$("#butfirstCustomer").attr("disabled", "disabled");
			} else {
				$("#butprevCustomer").removeAttr("disabled");
				$("#butfirstCustomer").removeAttr("disabled");
			}
		}
	});
}
</script>
