<?php /* Smarty version Smarty-3.0.8, created on 2015-10-27 16:29:00
         compiled from "templates/eshopper/common/pagination.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17019562f43dce8ee73-26108335%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2547529b8e4b9992500c30e7404ac90a564ac6d2' => 
    array (
      0 => 'templates/eshopper/common/pagination.tpl',
      1 => 1423345282,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17019562f43dce8ee73-26108335',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="pagination-area">
<?php if ($_smarty_tpl->getVariable('statuspagination')->value==1){?>
<ul class='pagination'>
	<?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']!=1){?>
     <li><a class='pageposition' href='?page=1<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'  title='First Page'>&laquo; First</a></li>
    <?php }?>
    
	<?php if ($_smarty_tpl->getVariable('InfoArray')->value['PREV_PAGE']){?>
      <li><a class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['PREV_PAGE'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
' title='Previous Page'>&laquo; Previous</a></li>
    <?php }?>

   <?php unset($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['name'] = 'ke';
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'] = is_array($_loop=$_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'] = 1;
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['start'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'] > 0 ? 0 : $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop']-1;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'];
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total']);
?>
        <?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']==$_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']]){?>
         <li><a class='number active'><?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
 </a></li>
        <?php }else{ ?>
         <li><a class='number' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'>  <?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
 </a></li>
        <?php }?>
   <?php endfor; endif; ?>
   
         <?php if ($_smarty_tpl->getVariable('InfoArray')->value['NEXT_PAGE']){?>
         <li><a  class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['NEXT_PAGE'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
' title='Next Page'>Next &raquo;</a></li>
 		 <?php }?>
         
   <?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']!=$_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES']&&$_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES']!=''){?>
         <li><a  class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'   title='Last Page'> Last &raquo; </a></li>
	 
   <?php }?>
   </ul>
   <div class="clear"></div>
<?php }?>
</div>