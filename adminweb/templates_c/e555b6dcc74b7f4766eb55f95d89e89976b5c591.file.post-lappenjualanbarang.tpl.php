<?php /* Smarty version Smarty-3.0.8, created on 2016-03-23 19:32:04
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/lappenjualanbarang/post-lappenjualanbarang.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2894556f28cc40515a7-48693249%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e555b6dcc74b7f4766eb55f95d89e89976b5c591' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/lappenjualanbarang/post-lappenjualanbarang.tpl',
      1 => 1447126680,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2894556f28cc40515a7-48693249',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include 'E:\xampp-php5.4\htdocs\izystore\adminweb\libraries\smarty\plugins\function.counter.php';
?><table class="table table-bordered table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Nama Produk</th>
    <th>Total Qty</th>
    <th>Total Harga</th>
  </tr>
</thead>
<tbody>
  <?php echo smarty_function_counter(array('start'=>0,'print'=>false),$_smarty_tpl);?>

  <?php $_smarty_tpl->tpl_vars['grand_total'] = new Smarty_variable(0, null, null);?><?php $_smarty_tpl->tpl_vars['jumlah_barang'] = new Smarty_variable(0, null, null);?>
  <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
    <tr>
      <td><?php echo smarty_function_counter(array(),$_smarty_tpl);?>
.</td>
      <td><?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</td>
      <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['jumlah'],0);?>
</td>
      <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total'],0);?>
</td>
    </tr>
    <?php $_smarty_tpl->tpl_vars['grand_total'] = new Smarty_variable($_smarty_tpl->getVariable('grand_total')->value+$_smarty_tpl->tpl_vars['data']->value['total'], null, null);?><?php $_smarty_tpl->tpl_vars['jumlah_barang'] = new Smarty_variable($_smarty_tpl->getVariable('jumlah_barang')->value+$_smarty_tpl->tpl_vars['data']->value['jumlah'], null, null);?>
  <?php }} ?>

</tbody>
<tfoot>
  <tr>
    <td colspan="2">Total</td>
    <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('jumlah_barang')->value,0);?>
 produk</td>
    <td style="text-align:right;">Rp. <strong><?php echo number_format($_smarty_tpl->getVariable('grand_total')->value,0);?>
</strong></td>
  </tr>
</tfoot>
</table>

