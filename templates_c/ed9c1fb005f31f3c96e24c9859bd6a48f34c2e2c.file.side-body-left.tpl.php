<?php /* Smarty version Smarty-3.0.8, created on 2015-12-02 04:32:28
         compiled from "templates/eshopper/common/side-body-left.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4428565e745c039f04-38273161%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ed9c1fb005f31f3c96e24c9859bd6a48f34c2e2c' => 
    array (
      0 => 'templates/eshopper/common/side-body-left.tpl',
      1 => 1449030474,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '4428565e745c039f04-38273161',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="left-sidebar">
  <div class="panel">
    <h2>Category</h2>
    <div class="panel-group category-products" id="accordian"><!--category-productsr--> 
      <?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacatproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['catproduct']->key;
?>
      <?php if ($_smarty_tpl->tpl_vars['catproduct']->value['jumlahsubcat']>0){?>
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"> 
          	<a data-toggle="collapse" data-parent="#accordian" href="#cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
"> <span class="badge pull-right"><i class="fa fa-plus"></i></span> <?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
 </a> </h4>
        </div>
        <div id="cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
" class="panel-collapse collapse">
          <div class="panel-body">
            <ul class="nav ">
              <?php  $_smarty_tpl->tpl_vars['subcat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['catproduct']->value['datasubcat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subcat']->key => $_smarty_tpl->tpl_vars['subcat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['subcat']->key;
?>
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['subcat']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['subcat']->value['name'];?>
</a></li>
              <?php }} ?>
            </ul>
          </div>
        </div>
      </div>
      <?php }else{ ?>
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
</a></h4>
        </div>
      </div>
      <?php }?>
      <?php }} ?> </div>
    <!--/category-products--> 
  </div>
  <div class="panel">
    <?php  $_smarty_tpl->tpl_vars['obj'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['kiri']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['obj']->key => $_smarty_tpl->tpl_vars['obj']->value){
?>
    <img class="img-responsive" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['obj']->value['banner']);?>
" />
  <?php }} ?>
  </div>
</div>
