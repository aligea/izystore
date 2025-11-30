<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 10:03:22
         compiled from "template/001/common/top-slideshow.tpl" */ ?>
<?php /*%%SmartyHeaderCode:126627253054ebe9fa50c533-84428518%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5612551a0af7b9b724850f23f5b7b428bd16f09d' => 
    array (
      0 => 'template/001/common/top-slideshow.tpl',
      1 => 1423598676,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '126627253054ebe9fa50c533-84428518',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
	<section id="slider"><!--slider-->
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div id="slider-carousel" class="carousel slide" data-ride="carousel">
						<ol class="carousel-indicators">
                        <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
                        <?php  $_smarty_tpl->tpl_vars['databanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('banner')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['databanner']->key => $_smarty_tpl->tpl_vars['databanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['databanner']->key;
?>
							<li data-target="#slider-carousel" data-slide-to="<?php echo $_smarty_tpl->getVariable('index')->value;?>
" <?php if ($_smarty_tpl->getVariable('index')->value==0){?> class="active" <?php }?>></li>
							<?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
                        <?php }} ?>    
						</ol>
						
						<div class="carousel-inner">
                        <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
                        <?php  $_smarty_tpl->tpl_vars['databanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('banner')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['databanner']->key => $_smarty_tpl->tpl_vars['databanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['databanner']->key;
?>
							<div class="item <?php if ($_smarty_tpl->getVariable('index')->value==0){?> active <?php }?>">
                                <a <?php echo $_smarty_tpl->tpl_vars['databanner']->value['url'];?>
>
                                	<img class="img-responsive" src="<?php echo $_smarty_tpl->tpl_vars['databanner']->value['banner'];?>
" alt="IMAGE BANNER" />
                                </a>							
                            </div>
                            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
						<?php }} ?>		
						</div>
						
						<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
							<i class="fa fa-angle-left"></i>
						</a>
						<a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
							<i class="fa fa-angle-right"></i>
						</a>
					</div>
					
				</div>
			</div>
		</div>
	</section><!--/slider-->
