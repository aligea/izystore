<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 10:03:22
         compiled from "template/001/common/side-catproducts.tpl" */ ?>
<?php /*%%SmartyHeaderCode:185817653454ebe9fa59d5a2-74074913%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '85407b323cdce2658cfff7e5e8fe486464b5bc89' => 
    array (
      0 => 'template/001/common/side-catproducts.tpl',
      1 => 1423602030,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '185817653454ebe9fa59d5a2-74074913',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
					<div class="left-sidebar">
						<h2>Category</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
						<?php  $_smarty_tpl->tpl_vars['datasidecat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('categories')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['datasidecat']->key => $_smarty_tpl->tpl_vars['datasidecat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['datasidecat']->key;
?>
                        	<?php if ($_smarty_tpl->tpl_vars['datasidecat']->value['jlhcat']>0){?>
                            <div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title">
										<a data-toggle="collapse" data-parent="#accordian" href="#cat-<?php echo $_smarty_tpl->tpl_vars['datasidecat']->value['id'];?>
">
											<span class="badge pull-right"><i class="fa fa-plus"></i></span>
											<?php echo $_smarty_tpl->tpl_vars['datasidecat']->value['judul'];?>

										</a>
									</h4>
								</div>
								<div id="cat-<?php echo $_smarty_tpl->tpl_vars['datasidecat']->value['id'];?>
" class="panel-collapse collapse">
									<div class="panel-body">
										<ul>
                                        <?php  $_smarty_tpl->tpl_vars['subcat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['datasidecat']->value['arrcat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subcat']->key => $_smarty_tpl->tpl_vars['subcat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['subcat']->key;
?>
											<li><a href="<?php echo $_smarty_tpl->tpl_vars['subcat']->value[1];?>
"><?php echo $_smarty_tpl->tpl_vars['subcat']->value[0];?>
</a></li>
                                        <?php }} ?>
										</ul>
									</div>
								</div>
							</div>
                            <?php }else{ ?>
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="product-list.php?cat=<?php echo $_smarty_tpl->tpl_vars['datasidecat']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['datasidecat']->value['judul'];?>
</a></h4>
								</div>
							</div>
                            <?php }?>
                        <?php }} ?>	
                            
						</div><!--/category-products-->
					
						
						<div class="shipping text-center"><!--shipping-->
							<img src="images/banner-1.jpg" alt="" />
						</div><!--/shipping-->
					
					</div>
