<?php /* Smarty version Smarty-3.0.8, created on 2015-11-10 13:40:13
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/product/view-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:174845641914d7ce4a0-67250861%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5206c721c3f3e0d3bb54aea0280c38a7fcc63f19' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/product/view-product.tpl',
      1 => 1447137608,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '174845641914d7ce4a0-67250861',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="row-fluid">
    <div class="span12">
        <h3 class="heading">PRODUCTS <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/loader.gif" id="loader" style="display:" /></h3>
        <div id="dt_a_wrapper" class="dataTables_wrapper form-inline" role="grid">
            <form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
            	<div class="row-fluid">
                  <div class="span5">
                        <select id="category" name="category" class="">
                          <option value="">--All Category--</option>
                        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                          <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</option>
                        <?php }} ?>  
                        </select>
                        <select name="dd_active" class="span3" id="dd_active">
                            <option value="" selected="selected">All Products</option>
                            <option value="active">Active Products</option>
                            <option value="nonactive">Nonactive Products</option>
                        </select>
                  </div>
                  <div class="span7" align="right">
                  		<label class="checkbox checkbox-success checkbox-inline">
                  			<input type="checkbox" class="cb_new" id="cb_new" value="yes" name="new"> New Products 
                  		</label>
						<label class="checkbox checkbox-success checkbox-inline">
							<input type="checkbox" class="cb_featured" id="cb_featured" value="yes" name="featured"> Featured Products  
						</label>
						<label class="checkbox checkbox-success checkbox-inline">
							<input type="checkbox"  class="cb_terlaris" id="cb_terlaris" value="yes" name="terlaris"> Best Seller 
						</label>
                  		<a class="btn" title="Export to Excel" href="javascript:exportdata();">
                    		<i class="splashy-document_a4_download"></i> Export this to xls
                    	</a>
                      <a type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/upload', 'Upload Products Data')"><i class="icon-upload"></i>Upload data Produk</a>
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
                            <option value="A.name">Nama produk</option>
                            <option value="qty_lt">Qty <= </option>
                            <option value="qty_gt">Qty >= </option>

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
                                <th>Category</th>
                                <th>Nama</th>
                                <th>New</th>
                                <th>Featured</th>
                                <th>Best Seller</th>
                                <th>Aktif</th>
                                <th>Qty</th>
                                <th>Harga</th>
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
</div>

<script type="text/javascript">
$(document).ready(function() {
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

	$('#cb_new').change(izydata);
	$('#cb_featured').change(izydata);
	$('#cb_terlaris').change(izydata);
	$('#dd_active').change(izydata);

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/data",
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
			console.log(json);
			// Data
			$("#tabeldata tbody").html("");
			no = 1;
			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					var featured = 'No';
					var new_product = 'No';
					var terlaris = 'No';
					var aktif = 'No';

					if (item.new == 'Y') new_product = 'Yes';
					if (item.featured == 1) featured = 'Yes';
					if (item.terlaris == 1) terlaris = 'Yes';
					if (item.status == 'Y') aktif = 'Yes';

					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="sepV_a"><i class="icon-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="sepV_a"><i class="icon-trash"></i></a> ';

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					field += '<td>'+item.categoryname+'</td>';
					field += '<td>'+item.name+'</td>';
					field += '<td>'+new_product+'</td>';
					field += '<td>'+featured+'</td>';
					field += '<td>'+terlaris+'</td>';
					field += '<td>'+aktif+'</td>';
					field += '<td style="text-align:right;">'+numeral(item.qty).format('0,0')+'</td>';
					field += '<td style="text-align:right;">'+numeral(item.price).format('0,0')+'</td>';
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
function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/export?" + $('#frmpage').serialize() + "&namafile=" + namafile;
  }
}
function tambahdata() {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/add', 'Add Product');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/edit/'+id, 'Edit Product');
}

</script>
