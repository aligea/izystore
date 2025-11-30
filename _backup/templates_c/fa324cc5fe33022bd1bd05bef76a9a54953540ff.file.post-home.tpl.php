<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 10:03:22
         compiled from "template/001/common/post-home.tpl" */ ?>
<?php /*%%SmartyHeaderCode:163460276754ebe9fa62cbf6-31976950%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fa324cc5fe33022bd1bd05bef76a9a54953540ff' => 
    array (
      0 => 'template/001/common/post-home.tpl',
      1 => 1423349774,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '163460276754ebe9fa62cbf6-31976950',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Features Items</h2>
                        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feature')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
                            <div class="col-sm-4">
                                <div class="product-image-wrapper">
                                    <div class="single-products">
                                            <div class="productinfo text-center">
                                                <a href="detailproduct.php?id=<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" title="Click to see detail">
                                                	<img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['gambar'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
" />
                                                </a>    
                                                <h2>Rp. <?php echo $_smarty_tpl->tpl_vars['data']->value['harga'];?>
</h2>
                                                <p><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
</p>
                                                <a href="javascript:void(0)" onclick="beliBarang(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
)"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                            </div>
                                    </div>
                                    
                                </div>
                            </div>
                        <?php }} ?>
					</div><!--features_items-->
					
					<div class="recommended_items"><!--recommended_items-->
						<h2 class="title text-center">Best Seller items</h2>
                            <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('terlaris')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
									<div class="col-sm-4">
										<div class="product-image-wrapper">
											<div class="single-products">
												<div class="productinfo text-center">
                                                <a href="detailproduct.php?id=<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" title="Click to see detail">
                                                	<img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['gambar'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
" />
                                                </a>    
													<h2>Rp. <?php echo $_smarty_tpl->tpl_vars['data']->value['harga'];?>
</h2>
													<p><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
</p>
													<a href="javascript:void(0)" onclick="beliBarang(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
)" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
												</div>
												
											</div>
										</div>
									</div>
                            <?php }} ?>
                            
					</div><!--/recommended_items-->
					
