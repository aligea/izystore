<?php /* Smarty version Smarty-3.0.8, created on 2015-06-16 09:41:09
         compiled from "template/001/common/post-detinvoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1230195909557f8cc5063e43-76578398%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4bf42acd4cd0d902d140a5aabed671625200766c' => 
    array (
      0 => 'template/001/common/post-detinvoice.tpl',
      1 => 1423584718,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1230195909557f8cc5063e43-76578398',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center"><?php echo $_smarty_tpl->getVariable('headtrans')->value['nofak'];?>
 SHOPPING CART DETAIL</h2>

<!-- isi konten page -->
<div class="single-blog-post" style="padding:3%;">
<?php if ($_smarty_tpl->getVariable('is_login')->value==true){?>
<div id="cart">
  <table cellpadding="2" cellspacing="2" border="0" class="table table-hover">
  <thead>
  	<tr class="">
        <th>PRODUCT.</th>
        <th>QTY.</th>
        <th style="text-align:right;">@PRICE.</th>
        <th style="text-align:right">TOTAL PRICE.</th>
    </tr>
  </thead>
  
  <tbody>
<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('detailtrans')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
	<tr>
    	<td><?php echo $_smarty_tpl->tpl_vars['data']->value['product_name'];?>
</td>
        <td><?php echo $_smarty_tpl->tpl_vars['data']->value['qty'];?>
</td>
        <td style="text-align:right;">Rp. <?php echo $_smarty_tpl->tpl_vars['data']->value['harga'];?>
</td>
        <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['harga']*$_smarty_tpl->tpl_vars['data']->value['qty']);?>
</td>
    </tr>
<?php }} ?>
  </tbody>
  <tfoot>
  	<tr>
    	<td colspan="3">Subtotal.</td>
        <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['total']);?>
</td>
    </tr>
  	<tr>
    	<td colspan="3">Total Shipping Fee. (<?php echo $_smarty_tpl->getVariable('headtrans')->value['totalberat'];?>
 Kg)</td>
        <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['ongkir']);?>
</td>
    </tr>
  	<tr>
    	<td colspan="3">Grandtotal.</td>
        <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['grandtotal']);?>
</td>
    </tr>
  </tfoot>

  </table>

<table class="table">
	<tr>
    	<td width="20%">DELIVERY.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['kulirservice'];?>
</td>
    </tr>
	<tr>
    	<td>LOCATION.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['kota'];?>
</td>
    </tr>
	<tr>
    	<td width="20%">NAME.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['atas_nama'];?>
</td>
    </tr>
	<tr>
    	<td width="20%">SHIPPING ADDRESS.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['alamat'];?>
</td>
    </tr>
	<tr>
    	<td width="20%">POSTAL CODE.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['kodepos'];?>
</td>
    </tr>
	<tr>
    	<td width="20%">TELEPHONE.</td>
        <td>: <?php echo $_smarty_tpl->getVariable('headtrans')->value['telepon'];?>
</td>
    </tr>
</table>

<hr />

    <div class="row">
    	<div class="col-md-4"><img src="<?php echo str_replace('../','',$_smarty_tpl->getVariable('headtrans')->value['gambar_shipping']);?>
" alt="gambar paket kiriman" class="img-responsive img-thumbnail" /></div>
        <div class="col-md-8">
        	<div>
            	<label class="control-label">No. Tracking : </label> <br />
                <?php echo $_smarty_tpl->getVariable('headtrans')->value['tracking'];?>
 0009123
            </div>
            <br />
            <div>
            	<label class="control-label">Info. :</label> <br />
                <?php echo $_smarty_tpl->getVariable('headtrans')->value['catatan'];?>
 baboi 
            </div>
        </div>
    </div>
</div>

<?php }else{ ?>
    <p>You must <a href="#modal-login" data-toggle="modal" data-target="#modal-login">signin</a> to continue. If you're not registered, please <a href="registration.php">signup</a> first.</p>
<?php }?>
</div>

</div>
