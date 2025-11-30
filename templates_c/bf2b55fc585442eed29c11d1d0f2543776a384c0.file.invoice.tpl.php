<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 09:22:46
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/invoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14954568250e6381eb2-09528955%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bf2b55fc585442eed29c11d1d0f2543776a384c0' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/invoice.tpl',
      1 => 1451380958,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14954568250e6381eb2-09528955',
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
    <div class="col-md-3"> <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left-memberarea.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
    <div class="col-md-9 padding-right">
      <div class="blog-post-area animated bounceInUp"> 
        <!-- judul page -->
        <h2 class="title text-center"> INVOICE </h2>
        <!-- isi konten page -->
        <div class="table-responsive">
		  <table cellspacing="0" cellpadding="0" class="table table-condensed table-bordered table-striped table-hover">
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
 $_from = $_smarty_tpl->getVariable('invoice')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
		    		<tr>
		    			<td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/detail_transaksi/<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
" ><?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
</a></td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</td>
		    			<td>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total']);?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['status'];?>
</td>
		    			<td><?php echo $_smarty_tpl->tpl_vars['data']->value['tracking'];?>
</td>
		    			<td>
		    				<?php if ($_smarty_tpl->tpl_vars['data']->value['status']=='rejected'){?>
		    					Ditolak
		    				<?php }else{ ?>
		    					Bank Transfer<br>[<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/confirm/<?php echo $_smarty_tpl->tpl_vars['data']->value['nofak'];?>
">Confirm Payment</a>]
		    				<?php }?>
		    			</td>
		    		</tr>
		    	<?php }} ?>
		    </tbody>
		  </table>
		</div>
      </div>
    </div>
  </div>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>
