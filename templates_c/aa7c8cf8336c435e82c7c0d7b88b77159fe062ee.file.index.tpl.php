<?php /* Smarty version Smarty-3.0.8, created on 2015-10-27 16:33:54
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17614562f4502416545-86799133%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aa7c8cf8336c435e82c7c0d7b88b77159fe062ee' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/index.tpl',
      1 => 1445937782,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17614562f4502416545-86799133',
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

<section id="slider"><!--slider-->
  <div class="container">
    <div class="row">
      <div class="col-sm-12">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['itemBanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['itemBanner']->key => $_smarty_tpl->tpl_vars['itemBanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['itemBanner']->key;
?>
            <li data-target="#slider-carousel" data-slide-to="<?php echo $_smarty_tpl->getVariable('index')->value;?>
" <?php if ($_smarty_tpl->getVariable('index')->value==0){?> class="active" <?php }?>></li>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?>
          </ol>
          <div class="carousel-inner"> <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['bannerobjek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bannerobjek']->key => $_smarty_tpl->tpl_vars['bannerobjek']->value){
?>
            <div class="item <?php if ($_smarty_tpl->getVariable('index')->value==0){?> active <?php }?>" style="padding-left:0;" align="center"> 
            	<a class="fancybox" rel="gallery1" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
" title="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
"> 
                  <img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgbanner.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
" original="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
"> 
                </a> 
            </div>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?> </div>
          <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> </div>
      </div>
    </div>
  </div>
  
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
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script> 
</section>
<!--/slider-->

  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
      </div>
      <div class="col-md-9 padding-right">
        <div class="features_items"><!--features_items-->
          <h2 class="title text-center">Features Items</h2>
          <?php $_smarty_tpl->tpl_vars['kolom'] = new Smarty_variable(1, null, null);?>
          <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('featuredproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['product']->key;
?>
          <div class="col-xs-6 col-sm-4 col-md-4">
            <div class="product-image-wrapper">
              <div class="single-products">
                <div class="productinfo text-center"> 
                	<a href="product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html" title="Click to see detail"> 
                     <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->tpl_vars['product']->value['images']);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" class="img-responsive img-thumbnail" /> 
                    </a>
                    <?php if ($_smarty_tpl->getVariable('allsettings')->value['show_price']){?>
                      <?php if ((!empty($_smarty_tpl->tpl_vars['product']->value['spesial']))){?>
                        <h2 style='margin-top: 10px;margin-bottom: 0px;'>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</h2> 
                        <strike><?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</strike>
                      <?php }else{ ?>
                        <h2>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</h2>
                      <?php }?>
                    <?php }?>
                  <p><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</p>
                  <a href="javascript:void(0)" onclick="addItemToCart(<?php echo $_smarty_tpl->tpl_vars['product']->value['id'];?>
)"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a> </div>
              </div>
            </div>
          </div>
          <?php }} ?> </div>
        <!--features_items-->
        
        <div class="recommended_items"><!--recommended_items-->
          <h2 class="title text-center">Best Seller items</h2>
          <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('bestsellerproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>
          <div class="col-xs-6 col-sm-4 col-md-4">
            <div class="product-image-wrapper">
              <div class="single-products">
                <div class="productinfo text-center"> 
                	<a href="product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html" title="Click to see detail"> 
                     <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->tpl_vars['product']->value['images']);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" class="img-responsive img-thumbnail" /> 
                    </a>
                    <?php if ($_smarty_tpl->getVariable('allsettings')->value['show_price']){?>
                      <?php if ((!empty($_smarty_tpl->tpl_vars['product']->value['spesial']))){?>
                        <h2 style='margin-top: 10px;margin-bottom: 0px;'>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</h2> 
                        <strike><?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</strike>
                      <?php }else{ ?>
                        <h2>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</h2>
                      <?php }?>
                    <?php }?>
                  <p><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</p>
                  <a href="javascript:void(0)" onclick="addItemToCart(<?php echo $_smarty_tpl->tpl_vars['product']->value['id'];?>
)"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a> </div>
              </div>
            </div>
          </div>
          <?php }} ?> </div>
        <!--/recommended_items--> 
      </div>
    </div>
  </div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>