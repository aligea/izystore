<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 11:39:03
         compiled from "template/001/common/post-products.tpl" */ ?>
<?php /*%%SmartyHeaderCode:85372481654ec0067a13e79-32105765%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3b5a60c9c594d30624666554b73faf5d69985a40' => 
    array (
      0 => 'template/001/common/post-products.tpl',
      1 => 1423598372,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '85372481654ec0067a13e79-32105765',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Product List</h2>
                        <div class="row">
                        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('productlist')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
                            <div class="col-sm-4">
                                <div class="product-image-wrapper">
                                    <div class="single-products">
                                            <div class="productinfo text-center">
                                                <a href="detailproduct.php?id=<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" title="Click to see detail"><img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['images'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
" /></a>
                                                <h2>Rp. <?php echo $_smarty_tpl->tpl_vars['data']->value['price'];?>
</h2>
                                                <p><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</p>
                                                <a onclick="beliBarang(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
); return false;" href="javascript:void(0)" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                            </div>
                                            <!--
                                            <div class="product-overlay">
                                                <div class="overlay-content">
                                                    <h2><?php echo $_smarty_tpl->tpl_vars['data']->value['price'];?>
</h2>
                                                    <p><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</p>
                                                    <a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                                </div>
                                            </div>
                                    		-->
                                    </div>
                                    
                                </div>
                            </div>
                        <?php }} ?>
                        </div>
						<div class="row">
                    	<?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
                        </div>
                    </div><!--features_items-->
