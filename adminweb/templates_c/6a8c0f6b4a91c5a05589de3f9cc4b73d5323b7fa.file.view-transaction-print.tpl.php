<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 16:09:04
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/transaction/view-transaction-print.tpl" */ ?>
<?php /*%%SmartyHeaderCode:907756824db0cea501-38533911%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6a8c0f6b4a91c5a05589de3f9cc4b73d5323b7fa' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/transaction/view-transaction-print.tpl',
      1 => 1446635133,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '907756824db0cea501-38533911',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" media="print" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<!-- Favicon -->
<link rel="shortcut icon" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/favicon.ico" />
</head>
<body>
<div class="container">

<table width="100%">
            	<tr valign="top">
                	<td width="60%">
                    	<img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['logo']);?>
" width="250px" />
                        <div><strong><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</strong></div>
                        <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
                        <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
                        <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
                    </td>
                    <td valign="top">
			        	<h3 align="center" class="heading1">Detail Transaksi</h3>
                        
                    </td>
                </tr>
            </table>
  <div class="table-responsive">
  <table class="" width="100%" cellpadding="4" cellspacing="4">
    <tr valign="top">
      <td width="50%"><table width="100%" cellpadding="2" cellspacing="1">
          <tr>
            <td width="150">Tanggal</td>
            <td width="1">:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['tanggal'];?>
</td>
          </tr>
          <tr>
            <td>No.Faktur</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['nofak'];?>
</td>
          </tr>
          <tr>
            <td>Total</td>
            <td>:</td>
            <td>Rp. <?php echo number_format($_smarty_tpl->getVariable('transaksi')->value['header']['grandtotal']);?>
</td>
          </tr>
          <tr>
            <td>Pengiriman</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['kulirservice'];?>
 - <?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['totalberat'];?>
 Kg.</td>
          </tr>
          
        </table></td>
      <td align="right"><table cellpadding="2" cellspacing="1">
          <tr>
            <td width="150">Username</td>
            <td width="1">:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['username'];?>
</td>
          </tr>
          <tr>
            <td>Nama</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['atas_nama'];?>
</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['alamat'];?>
</td>
          </tr>
          <tr>
            <td>Telp</td>
            <td>:</td>
            <td><?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['telepon'];?>
</td>
          </tr>
        </table></td>
    </tr>
  </table>
    <table class="table table-bordered table-striped table-detail" width="100%">
      <thead>
        <tr>
          <th width="10">No.</th>
          <th>Nama Barang</th>
          <th>Qty</th>
          <th>@Harga</th>
          <th>Disc</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
      
      <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
      <?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('transaksi')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
      <tr>
        <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
.</td>
        <td><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_barang'];?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['qty']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['harga']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['disc']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['totalharga']);?>
</td>
      </tr>
      <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
      <?php }} ?>
      </tbody>
      
      <tfoot>
        <tr>
          <td colspan="5">Subtotal :</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('transaksi')->value['header']['total']);?>
</td>
        </tr>
        <tr>
          <td colspan="5">Ongkos kirim (<?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['kulirservice'];?>
 - <?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['totalberat'];?>
 Kg.) :</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('transaksi')->value['header']['ongkir']);?>
</td>
        </tr>
        <tr>
          <td colspan="5">Grand total :</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('transaksi')->value['header']['grandtotal']);?>
</td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<style>
.table-responsive{
overflow-y:auto;
}
</style>
</body>
</html>
