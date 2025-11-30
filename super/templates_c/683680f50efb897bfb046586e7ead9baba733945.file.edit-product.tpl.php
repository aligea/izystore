<?php /* Smarty version Smarty-3.0.8, created on 2015-10-12 11:57:49
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/product/edit-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10829561b3dcd8afe31-63272102%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '683680f50efb897bfb046586e7ead9baba733945' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/product/edit-product.tpl',
      1 => 1442216952,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10829561b3dcd8afe31-63272102',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Product</p>
  <div class="row-fluid">
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tabUtama">Utama</a></li>
      <li><a href="#tabGambar">Gambar</a></li>
      <li><a href="#tabLainnya">Lainnya</a></li>
    </ul>
	<div class="tab-content">
      <div class="tab-pane active" id="tabUtama">
      <div class="row-fluid">
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="tanggal">Tanggal</label>
            <div class="controls">
              <input type="text" class="validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
"  />
              <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
            </div>
          </div>
        
          <div class="control-group">
            <label class="control-label" for="category">Category</label>
            <div class="controls">
              <select name="category_id" id="category_id" class="select_chosen">
              <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['category']->value['id']==$_smarty_tpl->getVariable('category_id')->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</option>
              <?php }} ?>
              </select>
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="name">Nama Produk</label>
            <div class="controls">
              <input type="text" name="name" id="name" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="merek">Merek</label>
            <div class="controls">
              <input type="text" name="merek" id="merek" placeholder="" class="validate[]" value="<?php echo $_smarty_tpl->getVariable('data')->value['merek'];?>
" />
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="simple">Ringkasan Produk</label>
            <div class="controls">
              <textarea id="simple" name="simple" class=""><?php echo $_smarty_tpl->getVariable('data')->value['simple'];?>
</textarea>
            </div>
          </div>
        
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="price">Harga (Rp.)</label>
            <div class="controls">
              <input type="text" name="price" id="price" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['price'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="special">Harga Spesial (Rp.)</label>
            <div class="controls">
              <input type="text" name="special" id="special" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['spesial'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="berat">Berat (Kg)</label>
            <div class="controls">
              <input type="text" name="berat" id="berat" placeholder="" class="validate[] angkakoma" value="<?php echo $_smarty_tpl->getVariable('data')->value['berat'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="disc">Diskon (%)</label>
            <div class="controls">
              <input type="text" name="disc" id="disc" placeholder="" class="validate[min[0], max[100]] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['disc'];?>
" />
            </div>
          </div>
        
          <div class="control-group">
            <label class="control-label" for="qty">Qty (item)</label>
            <div class="controls">
              <input type="text" name="qty" id="qty" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['qty'];?>
" />
            </div>
          </div>
        </div>
      </div>
    
      <div class="row-fluid">
        <p><span class="label label-inverse">Tulis deskripsi produk disini : </span></p>
        <textarea name="description" id="description" cols="30" rows="3" class="summernote"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['description']);?>
</textarea>
      </div>

      </div>
      
      <div class="tab-pane" id="tabGambar" title="Gambar">
      <div class="row-fluid">
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="images">Gambar utama</label>
            <div class="controls">
              <input type="text" class="form-control validate[required]" id="images" placeholder="url gambar" name="images" onchange="document.getElementById('view-images').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
">
              <a class="btn btn-small" href="javascript:browseImage('images')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
              <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
" />
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="images_additional">Gambar tambahan </label>
            <div class="controls">
              <input type="text" class="form-control validate[]" id="images_additional" placeholder="url gambar" >
              <a class="btn btn-small" href="javascript:browseImage('images_additional')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
              <a id="addImages" href="javascript:tambahGambar();" class="btn btn" title="Tambahkan gambar ini"><i class="splashy-add"></i></a>
            </div>
          </div>
        
          <table class="table table-hover table-condensed ">
            <tbody id="tabelgambar">
            <?php $_smarty_tpl->tpl_vars['images_additional'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['images_additional'],true), null, null);?>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(1, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('images_additional')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value){
?>
              <tr id="row_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
">
                <td>
                  <a class="cbox_single cboxElement" title="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
</a>
                  <input type="hidden" name="imgadd[a<?php echo $_smarty_tpl->getVariable('index')->value;?>
]" id="imgadd_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
" />
                </td>
                <td><a href="javascript:hapusGambar('a<?php echo $_smarty_tpl->getVariable('index')->value;?>
');" title="Hapus gambar ini"><i class="icon icon-remove"></i></a></td>
              </tr>
              <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?>  
            </tbody>
          </table>
        </div>
      </div>
      </div>
      
      <div class="tab-pane" id="tabLainnya" title="Lainnya">
      <div class="row-fluid">
        <div class="span6">
        <?php $_smarty_tpl->tpl_vars['atribut'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut'],true), null, null);?>
        <?php $_smarty_tpl->tpl_vars['atribut2'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut2'],true), null, null);?>
        <div class="control-group">
          <label for="atribut_name" class="control-label">Nama Atribut ke 1</label>
          <div class="controls">
            <select name="atribut_name" id="atribut_name">
              <option value="" selected="selected">Tidak ada atribut</option>
            <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
              <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
" <?php if ($_smarty_tpl->getVariable('atribut')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
            <?php }} ?>
            </select>
          </div>
        </div>
        <div class="control-group">
          <label for="atribut_data" class="control-label">Data Atribut ke 1</label>
          <div class="controls">
            <textarea name="atribut_data" id="atribut_data"><?php echo $_smarty_tpl->getVariable('atribut')->value['data'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>
        
        <div class="control-group">
          <label for="atribut2_name" class="control-label">Nama Atribut ke 2</label>
          <div class="controls">
            <select name="atribut2_name" id="atribut2_name">
              <option value="" selected="selected">Tidak ada atribut</option>
            <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
              <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
" <?php if ($_smarty_tpl->getVariable('atribut2')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
            <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="control-group">
          <label for="atribut2_data" class="control-label">Data Atribut ke 2</label>
          <div class="controls">
            <textarea name="atribut2_data" id="atribut2_data"><?php echo $_smarty_tpl->getVariable('atribut2')->value['data'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>
        
        </div>
        <div class="span6">
        <div class="control-group">
          <label for="tag" class="control-label">Tag</label>
          <div class="controls">
            <textarea name="tag" id="tag"><?php echo $_smarty_tpl->getVariable('data')->value['tag'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>

        <div class="control-group">
          <label for="setadd" class="control-label">Status</label>
          <div class="controls">
            <select name="status" id="status">
              <option value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='Y'){?> selected="selected" <?php }?>>Tampilkan produk ini</option>
              <option value="N" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='N'){?> selected="selected" <?php }?>>Jangan tampilkan</option>
            </select>
          </div>
        </div>
        
            <div class="control-group">
              <label for="setadd" class="control-label"></label>
              <div class="controls">
                <label for="new" class="radio"><input type="checkbox" name="new" id="new" value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['new']=='Y'){?> checked="checked" <?php }?> /> New Product</label>
                <label for="featured" class="radio"><input type="checkbox" name="featured" id="featured" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['featured']=='1'){?> checked="checked" <?php }?> /> Featured Product</label>
                <label for="terlaris" class="radio"><input type="checkbox" name="terlaris" id="terlaris" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['terlaris']=='1'){?> checked="checked" <?php }?> /> Produk Terlaris</label>
              </div>
            </div>
        </div>
      </div>  
      </div>
      
    </div>
  </div>
  <div class="row-fluid">
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product', 'Data Produk')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
  </div>
  </fieldset>
</form>

<script>
var activeEditor = {};
$(document).ready(function(){
  $('.summernote').summernote({
      height: 200,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
});
</script>

<style>
.tab-content{
overflow:hidden;
}
.nav-tabs{
border:1px thin #000;;
}
</style>
<script>
  $('#myTab a').click(function(e) {
	e.preventDefault();
	$(this).tab('show');
  });
</script>


<script>
var autoId = 1;

function hapusGambar(rowId){
  var konfirm = confirm("Yakin hapus gambar ini ?");
  if(!konfirm){
    return;
  }
  $('#row_'+rowId).remove();
}

function tambahGambar(){
  var urlgambar = $('#images_additional').val();
  var tr = document.createElement('tr');
  
  if(urlgambar == ""){
    toastr["error"]("Harap isi url gambar terlebih dahulu.");
	return;
  }
  
  tr.id = 'row_' + autoId;
  tr.innerHTML += '<td><a class="cbox_single cboxElement" title="'+urlgambar+'" href="'+urlgambar+'">'+urlgambar+'</a><input type="hidden" name="imgadd['+autoId+']" id="imgadd_'+autoId+'" value="'+urlgambar+'" /></td>';
  tr.innerHTML += '<td><a href="javascript:hapusGambar(\''+autoId+'\');" title="Hapus gambar ini"><i class="icon icon-remove"></i></a></td>';
  autoId++;
  $('#tabelgambar').append(tr);
  $('#images_additional').val(null);
}
</script>

<script>
$(document).ready(function(){
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  if(status === true){
	    submitForm(form);
	  }
	}
  });
  //$('#berat').number(true, 2);
  //$('#disc').number(true, 2);
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/query-update',	
    type:'POST',
	data : $(formElm).serialize(),
	beforeSend : function(){
	  disableThisForm(formElm);
	},
	complete : function(){
	  activateThisForm(formElm);
	},
	error : function(response){
	  toastr["error"](response.statusText);
	},
	success: function(response){
	  var result = $.trim(response);
	  if(result == 'berhasil'){
	    toastr["success"]("Berhasil disimpan.");
		//$(formElm)[0].reset();
	  }else{
	  	toastr["error"](response);
	  }
	}
  });
}
function disableThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.attr('disabled', 'disabled');
	$('#loader-form').show();
}
function activateThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.removeAttr('disabled', 'disabled');
	$('#loader-form').hide();
}
</script>

