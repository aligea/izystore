<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 11:02:43
         compiled from "template/001/common/post-search.tpl" */ ?>
<?php /*%%SmartyHeaderCode:103829880254ebf7e39a8615-39766135%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '467144597b9b1dafd41d0157042f814445bca1dc' => 
    array (
      0 => 'template/001/common/post-search.tpl',
      1 => 1423600146,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '103829880254ebf7e39a8615-39766135',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Result Search <?php if ($_smarty_tpl->getVariable('jlhcari')->value>0){?> <?php echo $_smarty_tpl->getVariable('jlhcari')->value;?>
 found  <?php }else{ ?> Not Found <?php }?></h2>
                        <div class="row">
                        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('productsearch')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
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
