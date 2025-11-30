<?php /* Smarty version Smarty-3.0.8, created on 2015-11-27 10:29:23
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/product/browse-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20225657ce13474ab9-22271167%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cd37936241c06b5659299d1d04f061674d627e0c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/product/browse-product.tpl',
      1 => 1448594957,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20225657ce13474ab9-22271167',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta charset="utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>IZYSTORE | ADMIN PAGE</title>
    
        <!-- Bootstrap framework -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css?" />
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap-responsive.min.css" />
        <!-- blue theme-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/eastern_blue.css" id="link_theme" />
        <!-- breadcrumbs-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jBreadcrumbs/css/BreadCrumb.css" />
        <!-- tooltips-->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/qtip2/jquery.qtip.min.css" />
        <!-- code prettify -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/google-code-prettify/prettify.css" />    
        <!-- notifications -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/sticky/sticky.css" />    
        <!-- splashy icons -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/img/splashy/splashy.css" />
		
        <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jquery-ui/css/Aristo/Aristo.css" />
        
        
        <!-- main styles -->
            <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/style.css" />
			
            <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
	
        <!-- Favicon -->
            <link rel="shortcut icon" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/favicon.ico" />
            
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-1.10.2.min.js"></script>
        
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>
<!-- main bootstrap js -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/js/bootstrap.min.js"></script>
<!-- lightbox -->

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/jquery-ui/jquery-ui-1.8.20.custom.min.js"></script>
<!-- touch events for jquery ui-->


<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.number.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/numeral.min.js"></script>




    </head>
<body>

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
					field += '<td><a title="Edit" href="javascript:pilihProduct(\''+item.id+'\',\''+item.name+'\')" class="btn">Pilih</a></td> ';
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

</script>




</body>
</html>