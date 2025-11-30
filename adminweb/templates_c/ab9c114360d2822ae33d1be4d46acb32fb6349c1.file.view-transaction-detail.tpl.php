<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 16:06:52
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/transaction/view-transaction-detail.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2401456824d2cc72028-41379234%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ab9c114360d2822ae33d1be4d46acb32fb6349c1' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/transaction/view-transaction-detail.tpl',
      1 => 1446436963,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2401456824d2cc72028-41379234',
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
<title><?php echo $_smarty_tpl->getVariable('headtrans')->value['nofak'];?>
</title>
<!-- Bootstrap framework -->
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css?" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap-responsive.min.css" />
<!-- blue theme-->
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/eastern_blue.css" id="link_theme" />
<!-- main styles -->
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/style.css" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<!-- Favicon -->
<link rel="shortcut icon" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/favicon.ico" />
</head>
<body>
<div class="container">
  <h3 class="heading">Detail Transaksi <?php echo $_smarty_tpl->getVariable('transaksi')->value['header']['nofak'];?>
</h3>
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
    <table class="table table-bordered table-striped">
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
        <td><a href="<?php echo $_smarty_tpl->getVariable('baseurlroot')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['detail']->value['alias'];?>
.html" target="_blank"><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_barang'];?>
</a></td>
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
