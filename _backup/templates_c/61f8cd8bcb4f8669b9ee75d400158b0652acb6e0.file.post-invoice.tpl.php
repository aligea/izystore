<?php /* Smarty version Smarty-3.0.8, created on 2015-02-27 22:13:22
         compiled from "template/001/common/post-invoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:144357780854f089923c6420-10071243%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '61f8cd8bcb4f8669b9ee75d400158b0652acb6e0' => 
    array (
      0 => 'template/001/common/post-invoice.tpl',
      1 => 1425014718,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '144357780854f089923c6420-10071243',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center">INVOICE</h2>

<!-- isi konten page -->
<div class="single-blog-post">
<?php if ($_smarty_tpl->getVariable('is_login')->value==true){?>
  <table class="table table-hover" cellpadding="0" cellspacing="0">
    <thead>
    	<tr class="">
        	<th>INVOICE NO.</th>
            <th>DATE.</th>
            <th>TOTAL PRICE.</th>
            <th>STATUS.</th>
            <th>NO.TRACKING.</th>
            <th>PAYMENT.</th>
        </tr>
    </thead>
    <tbody>
    <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datafaktur')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
    	<tr>
        	<td><a href="detinvoice.php?nofak=<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
</a></td>
            <td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</td>
            <td align="right">IDR <span class="angka"><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['data']->value['grandtotal'];?>
<?php $_tmp1=ob_get_clean();?><?php echo number_format($_tmp1);?>
</span></td>
            <td><?php echo ucfirst($_smarty_tpl->tpl_vars['data']->value['status']);?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['data']->value['tracking'];?>
</td>
            <td>Bank Transfer <br /> [<a href="confirm.php?nofak=<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
">Confirm Payment</a>]</td>
        </tr>
    <?php }} ?>
    </tbody>
  </table>
<?php }else{ ?> 
	<p>You must <a href="signin.php">signin</a> to continue. If you're not registered, please signup first.</p>
<?php }?> 
</div>

</div>
