<?php /* Smarty version Smarty-3.0.8, created on 2015-10-28 03:29:16
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:160275630410c473df3-37549902%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e12ecc9b8e5e29c7da19a38f11cef39e40c3cf22' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/product.tpl',
      1 => 1445919001,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '160275630410c473df3-37549902',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<body>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jquery.jcarousel.min.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jcarousel.responsive.js"></script>
<link type="text/css" rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jcarousel.responsive.css" />


  <!-- Add mousewheel plugin (this is optional) --> 
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/lib/jquery.mousewheel-3.0.6.pack.js"></script> 
  
  <!-- Add fancyBox -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 
  
  <!-- Optionally add helpers - button, thumbnail and/or media -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.css?v=1.0.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.js?v=1.0.5"></script> 
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-media.js?v=1.0.6"></script>
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.css?v=1.0.7" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.js?v=1.0.7"></script> 
  <script>
$(document).ready(function() {
	$(".fancybox").fancybox();
});
</script> 
<script>
$(document).ready(function(){
  $('.swapToPreview').click(function(){
	  var thumb = $(this).attr('thumb');
	  var original = $(this).attr('original');
	  
	  var thumb2 = $('#preview-image').attr('thumb');
	  var original2 = $('#preview-image').attr('original');
	 
	 $(this).attr('thumb', thumb2);
	 $(this).attr('src', thumb2); 
	 $(this).attr('original', original2); 
	 
	 $('#preview-image').attr('thumb', thumb);
	 $('#preview-image').attr('src', original); 
	 $('#preview-image').attr('original', original); 
	 
	 $('#preview-image').parent().attr('href', original);
  });
});
</script>      
<div class="container">
  <div class="row">
    <div class="col-md-3"> <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
    <div class="col-md-9">
    <div class="content-page animated bounceInUp">
       <div class="page-header">
           <h1><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</h1>
           <div class="breadcrumbs">
           <ol class="breadcrumb">
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
">Home</a></li>
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Products</a></li>
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->getVariable('product')->value['category_alias'];?>
"><?php echo $_smarty_tpl->getVariable('product')->value['category_name'];?>
</a></li>
              <li class="active"><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</li>
          </ol>
       	  </div>
       </div>
       
       <div class="row">
         <div class="col-md-6">
           <a href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('product')->value['images']);?>
" class="fancybox"  title="<?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
">
         	<img id="preview-image" class="img-responsive img-thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('product')->value['images']);?>
" thumb="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->getVariable('product')->value['images']);?>
" original="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('product')->value['images']);?>
" />
           </a>
         </div>
         <div class="col-md-6">
          <?php $_smarty_tpl->tpl_vars['add_images'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('product')->value['images_additional'],true), null, null);?>
          <?php $_smarty_tpl->tpl_vars['jumlah_add_img'] = new Smarty_variable(count($_smarty_tpl->getVariable('add_images')->value), null, null);?>
          <?php if ($_smarty_tpl->getVariable('allsettings')->value['setadd']==1&&$_smarty_tpl->getVariable('jumlah_add_img')->value>0){?>
            <div class="jcarousel-wrapper">
                <div class="jcarousel">
                    <ul>
                      <?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('add_images')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value){
?>
						<li><a href="javascript:;"><img  class="img-thumbnail swapToPreview" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo $_smarty_tpl->tpl_vars['image']->value;?>
" thumb="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo $_smarty_tpl->tpl_vars['image']->value;?>
" original="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['image']->value);?>
" /></a></li>
                      <?php }} ?>
                    </ul>
                </div>

                <a href="#" class="jcarousel-control-prev">&lsaquo;</a>
                <a href="#" class="jcarousel-control-next">&rsaquo;</a>
            </div>
          <?php }?>	
            <div class="product-information" style="padding:35px;">
            <?php if (!empty($_smarty_tpl->getVariable('product',null,true,false)->value['merek'])){?>
              <h3>Merek : <?php echo $_smarty_tpl->getVariable('product')->value['merek'];?>
</h3>
            <?php }?>
            
            <span style="margin-top:0;">Stok tersedia (<?php echo $_smarty_tpl->getVariable('product')->value['qty'];?>
)</span>
            
            <div class="row">
            <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)||!empty($_smarty_tpl->getVariable('atribut2',null,true,false)->value)){?>
              <div class="col-md-6">
                <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)){?>
                <div class="control-group inline">
                  <label for="value_atribut" class="control-label"><?php echo strtoupper($_smarty_tpl->getVariable('atribut')->value['name']);?>
</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut" id="nama_atribut" value="<?php echo $_smarty_tpl->getVariable('atribut')->value['name'];?>
" />
                    <select name="value_atribut" class="form-control" id="value_atribut">
                    <?php  $_smarty_tpl->tpl_vars['atr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('atribut')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['atr']->key => $_smarty_tpl->tpl_vars['atr']->value){
?>
                        <option value="<?php echo ($_smarty_tpl->tpl_vars['atr']->value);?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['atr']->value);?>
</option>
                    <?php }} ?>
                    </select>
                  </div>
                </div>
                <?php }?>
			  </div>
              <div class="col-md-6">
                <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)){?>
                <div class="control-group inline">
                  <label for="value_atribut2" class="control-label"><?php echo strtoupper($_smarty_tpl->getVariable('atribut2')->value['name']);?>
</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut2" id="nama_atribut2" value="<?php echo $_smarty_tpl->getVariable('atribut2')->value['name'];?>
" />
                    <select name="value_atribut2" class="form-control" id="value_atribut2">
                    <?php  $_smarty_tpl->tpl_vars['atr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('atribut2')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['atr']->key => $_smarty_tpl->tpl_vars['atr']->value){
?>
                        <option value="<?php echo ($_smarty_tpl->tpl_vars['atr']->value);?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['atr']->value);?>
</option>
                    <?php }} ?>
                    </select>
                  </div>
                </div>
                <?php }?>
              </div>
            <?php }?>
            </div>
            
            
            <span>
            <span class="price">
              <?php if ($_smarty_tpl->getVariable('allsettings')->value['show_price']){?>
                <?php if (!empty($_smarty_tpl->getVariable('product',null,true,false)->value['spesial'])){?>
                <strike style='font-size:18px;'>Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>
</strike> Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['spesial']);?>

                <?php }else{ ?>
                Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>

                <?php }?>
              <?php }?>
            </span>
         	<button onclick="addItemToCart(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" class="btn btn-fefault cart" type="button"> <i class="fa fa-shopping-cart"></i> Add to cart </button>
            </span><br>
            <span>
              <?php if (!empty($_smarty_tpl->getVariable('datatag',null,true,false)->value)){?>tag :<?php }?>
              <?php  $_smarty_tpl->tpl_vars['tag'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datatag')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['tag']->key => $_smarty_tpl->tpl_vars['tag']->value){
?>
                <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/tag/<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>
">#<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>

                </a>
              <?php }} ?>
            </span>
            
            </div>
         </div>
       </div>
    
      <div class="row">
        <div class="col-xs-12" align="justify" style="margin-top:5px;">
          <?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('product')->value['description']);?>

        </div>
      </div>
    </div>
            
    </div>
  </div>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>
