<?php /* Smarty version Smarty-3.0.8, created on 2015-11-02 08:38:54
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/detailinvoice.tpl" */ ?>
<?php /*%%SmartyHeaderCode:37265637211eee5f85-35046887%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2ddd27ac1ce221ed174df760de261d532672d448' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/detailinvoice.tpl',
      1 => 1446453512,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '37265637211eee5f85-35046887',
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
					<div class="col-md-3"> <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
					<div class="col-md-9 padding-right">
						<div class="blog-post-area animated bounceInUp">
							<!-- judul page -->
							<h2 class="title text-center"> Detail invoice </h2>
							<!-- isi konten page -->
							<div class="single-blog-post">
								<!-- isi konten page -->
								<div class="single-blog-post" style="padding:3%;">
									<div class="row">
										<div class="col-xs-6">
											<dl class="dl-horizontal">
											  <dt>Tanggal</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['tanggal'];?>
</dd>
											  <dt>Kurir Pengiriman</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['kulirservice'];?>
</dd>
											  <dt>Kota Tujuan</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['kota'];?>
</dd>
											</dl>	
										</div>
									  	<div class="col-xs-6">
									  		<dl class="dl-horizontal">
											  <dt>Nama Penerima</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['atas_nama'];?>
</dd>
											  <dt>Alamat Tujuan</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['alamat'];?>
</dd>
											  <dt>Kode Pos</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['kodepos'];?>
</dd>
											  <dt>Nomor Telepon</dt>
											  <dd><?php echo $_smarty_tpl->getVariable('headtrans')->value['telepon'];?>
</dd>
											</dl>
									  	</div>

									</div>
									<div id="cart">
										<table class="table table-condensed table-bordered table-striped table-hover">
									        <thead>
									          <tr class="">
									          	<th>Item</th>
									            <th>Quantity</th>
									            <th>Price</th>
									            <th>Total</th>
									          </tr>
									        </thead>
									        <tbody>
									        <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('detailtrans')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
									          <tr class="row_cart" >
									            <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->getVariable('barang')->value['info']->alias;?>
"><?php echo $_smarty_tpl->tpl_vars['barang']->value['product_name'];?>
</a> 
									            	<?php if ($_smarty_tpl->tpl_vars['barang']->value['disc_perc']>0){?>
									            		(disc <?php echo $_smarty_tpl->tpl_vars['barang']->value['disc_perc'];?>
%)
									            	<?php }?> 
									            </td>
												<td><?php echo $_smarty_tpl->tpl_vars['barang']->value['qty'];?>
</td>
												<td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['harga']);?>
</td>
												<td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['totalharga']);?>
</td>
									          </tr>
									        <?php }} ?>
									        </tbody>
									        <tfoot>
									          <tr>
									            <td style="text-align:right;" colspan="3">Subtotal : </td>
									            <td style="text-align:right;"><span id="headcart_subtotal">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['total']);?>
</span></td>
									          </tr>
									          <tr>
									            <td style="text-align:right;" colspan="3">Total Shipping Fee. (<?php echo $_smarty_tpl->getVariable('headtrans')->value['totalberat'];?>
 Kg)</td>
									            <td style="text-align:right;"><span id="headcart_jumlah_item">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['ongkir']);?>
</span></td>
									          </tr>
									          <tr>
									            <td style="text-align:right;" colspan="3">Grandtotal.</td>
									            <td style="text-align:right;"><span id="headcart_totalberat_cart">Rp. <?php echo number_format($_smarty_tpl->getVariable('headtrans')->value['grandtotal']);?>
</span></td>
									          </tr>
									        </tfoot>
									    </table>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
		</body>
	</html>