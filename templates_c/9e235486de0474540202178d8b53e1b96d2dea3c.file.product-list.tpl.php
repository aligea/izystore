<?php /* Smarty version Smarty-3.0.8, created on 2015-10-27 16:29:00
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/product-list.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3935562f43dc84d236-65938388%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9e235486de0474540202178d8b53e1b96d2dea3c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/product-list.tpl',
      1 => 1445916819,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3935562f43dc84d236-65938388',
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
<div class="container">
  <div class="row">
    <div class="col-md-3"> <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
    <div class="col-md-9 padding-right">
      <div class="features_items">
        <h2 class="title text-center">Product List - <?php echo $_smarty_tpl->getVariable('category_name')->value;?>
 (<?php echo $_smarty_tpl->getVariable('jlhdata')->value;?>
)</h2>
        <div class="row">
          <div class="col-md-12 align-right">
            <form id="order" class="form-inline pull-right" method="get" action="<?php echo $_smarty_tpl->getVariable('_SERVER')->value['PHP_SELF'];?>
">
              <div class="form-group">
                <label>Sort By</label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option <?php if (($_GET['order']=='name')){?> selected="selected" <?php }?> value="name" >Alphabet (A-Z)</option>
                    <option <?php if (($_GET['order']=='dname')){?> selected="selected" <?php }?> value="dname" >Alphabet (Z-A)</option>
                    <option <?php if (($_GET['order']=='newest')){?> selected="selected" <?php }?> value="newest" >Newest Products</option>
                    <option <?php if (($_GET['order']=='oldest')){?> selected="selected" <?php }?> value="oldest" >Oldest Products</option>
                    <option <?php if (($_GET['order']=='highest')){?> selected="selected" <?php }?> value="highest" >Highest Price</option>
                    <option <?php if (($_GET['order']=='lowest')){?> selected="selected" <?php }?> value="lowest" >Lowest Price</option>
                </select>
                <input type="hidden" name="q" value="<?php echo $_GET['q'];?>
">
              </div>
            </form>
          </div>
        </div>
        <div class="row">
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
        <div class="col-md-4 col-sm-6">
          <div class="product-image-wrapper">
            <div class="single-products">
              <div class="productinfo text-center"> 
                <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
.html" title="Click to see detail"> 
                  <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgproduct.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->tpl_vars['data']->value['images']);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
" class="img-responsive img-thumbnail" /> </a>
                  <?php if ($_smarty_tpl->getVariable('allsettings')->value['show_price']){?>
                    <?php if ((!empty($_smarty_tpl->tpl_vars['data']->value['spesial']))){?>
                      <h2 style='margin-top: 10px;margin-bottom: 0px;'>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['spesial']);?>
</h2> 
                      <strike><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['price']);?>
</strike>
                    <?php }else{ ?>
                      <h2>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['price']);?>
</h2>
                    <?php }?>
                  <?php }?>
                <p><?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</p>
                <a href="javascript:void(0)" onClick="addItemToCart(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
)"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a> </div>
            
            <div class="sale-box" <?php echo $_smarty_tpl->tpl_vars['data']->value['new'];?>
>
            <?php if ($_smarty_tpl->tpl_vars['data']->value['new']=='Y'){?>
            	<span class="new"></span>
            <?php }elseif($_smarty_tpl->tpl_vars['data']->value['featured']==1){?>
                <span class="featured"></span>
            <?php }elseif($_smarty_tpl->tpl_vars['data']->value['terlaris']==1){?>
            	<span class="best-seller"></span>    
            <?php }?>    
            </div>
            
            <?php if ($_smarty_tpl->tpl_vars['data']->value['disc']>0){?>
            <div class="disc-box"><span>DISC<br> <?php echo $_smarty_tpl->tpl_vars['data']->value['disc'];?>
%</span></div>
            <?php }?>
            </div>
          </div>
        </div>
        <?php }} ?> 
        </div>
      </div>
		
      <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> 
    </div>
  </div>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<script type="text/javascript">
</script>
<style type="text/css">
.order_custom{
  margin-bottom: 10px;
}
h2 .text-center{
  margin-bottom: 10px;
}

</style>
</body>
</html>