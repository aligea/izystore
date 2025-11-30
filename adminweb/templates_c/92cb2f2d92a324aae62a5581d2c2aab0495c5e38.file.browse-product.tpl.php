<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 12:28:36
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/product/browse-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:658256821a04b06ff8-43142802%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '92cb2f2d92a324aae62a5581d2c2aab0495c5e38' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/product/browse-product.tpl',
      1 => 1451366912,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '658256821a04b06ff8-43142802',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    
    <link rel="icon" type="image/png" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
    <link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
'/>
    <link rel="icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
    <link rel="shortcut icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />

    <title>IZYSTORE | ADMIN PAGE</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">-->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/font-awesome/css/font-awesome.min.css">
    
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/dist/css/skins/_all-skins.min.css">
    
    <!-- jQuery 2.1.4 -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/css/validationEngine.jquery.css" type="text/css"/>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/js/jquery.validationEngine.js" type="text/javascript"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/js/languages/jquery.validationEngine-en.js" type="text/javascript"></script>


    <!-- toastr notification -->
    <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.css">
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.js"></script>

        <!-- SlimScroll -->
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/slimScroll/jquery.slimscroll.min.js"></script>
        <!-- FastClick -->
        <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/fastclick/fastclick.min.js"></script>

    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery.number.js"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/numeral.min.js"></script>

    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/summernote-master/dist/summernote.custom.js"></script>
    <link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/summernote-master/dist/summernote.css" type="text/css" rel="stylesheet" />
    <link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/lib/font-awesome-4.4.0/css/font-awesome.min.css" type="text/css" rel="stylesheet" />

    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jquery-ui/css/Aristo/Aristo.css" />
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jquery-ui/jquery-ui-1.8.20.custom.min.js"></script>

    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/chosen/chosen.jquery.min.js"></script>
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/chosen/chosen.css" type="text/css"/>

    <style>
      .table thead th {
          background-color: #eaf5f8 !important;
      }
      .input-150{
      width:150px;
      display:inline-block;
      }
      .input-100{
      width:100px;
      display:inline-block;
      }
    </style>

  </head>

  <body class="hold-transition skin-blue sidebar-mini">
  	 <section class="content">

      <!-- Default box -->
      <div class="box container">
        <div class="box-body" id="contentpage" style="min-height:565px;">

        	<div class="page-header">
			  <h3>PRODUCT</h3>
			</div>

			<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
			<div class="row">
				<div class="col-md-12"> 
					<div class="row">
						
					</div>
					<div class="row">
						<div class="col-md-3">
							<select id="category" name="category" class="form-control">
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
						</div>
						<div class="col-md-9">
							<label class="checkbox-inline">
				  				<input type="checkbox" class="cb_new" id="cb_new" value="yes" name="new"> New Products 
					  		</label>
							<label class="checkbox-inline">
								<input type="checkbox" class="cb_featured" id="cb_featured" value="yes" name="featured"> Featured Products  
							</label>
							<label class="checkbox-inline">
								<input type="checkbox"  class="cb_terlaris" id="cb_terlaris" value="yes" name="terlaris"> Best Seller 
							</label>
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
				        <option value="" selected="selected">--Pilih Filter--</option>
				        <option value="A.name">Nama Produk</option>
			            <option value="qty_lt">Qty <= </option>
			            <option value="qty_gt">Qty >= </option>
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
        	<!-- =================================== -->
			<!-- <div class="row-fluid">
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
			</div> -->


	  	</div><!-- /.box-body -->
        <div class="overlay" id="loader-form" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
        <div class="overlay" id="loader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
      </div><!-- /.box -->
    </section>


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
					field += '<td><a title="Edit" href="javascript:pilihProduct(\''+item.id+'\',\''+item.name+'\')" class="btn btn-default">Pilih</a></td> ';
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