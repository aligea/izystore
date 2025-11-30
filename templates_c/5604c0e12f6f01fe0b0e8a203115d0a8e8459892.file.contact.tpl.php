<?php /* Smarty version Smarty-3.0.8, created on 2015-11-09 03:58:40
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/contact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1962564019f02c8571-82764413%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5604c0e12f6f01fe0b0e8a203115d0a8e8459892' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/contact.tpl',
      1 => 1447041511,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1962564019f02c8571-82764413',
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
</head><!--/head-->

<body>
	<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
	    
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
				</div>
				
				<div class="col-sm-9 padding-right">
                    <div class="blog-post-area">
						<h2 class="title text-center">Contact Us</h2>
						<!-- isi konten page -->
						<div class="single-blog-post">

							<div class="row">
								<strong><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
</strong><br />
								Alamat : <?php echo $_smarty_tpl->getVariable('setting')->value['alamat'];?>
 <br>
								Kota : <?php echo $_smarty_tpl->getVariable('setting')->value['kota'];?>
 <br>
								Telpon : <?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
<br>
								Email : <?php echo $_smarty_tpl->getVariable('setting')->value['email'];?>
<br>
								<?php if ($_smarty_tpl->getVariable('setting')->value['facebook']!=''){?>Facebook : <?php echo $_smarty_tpl->getVariable('setting')->value['facebook'];?>
<br> <?php }?>	
								<?php if ($_smarty_tpl->getVariable('setting')->value['twitter']!=''){?>twitter : <?php echo $_smarty_tpl->getVariable('setting')->value['twitter'];?>
<br> <?php }?>	
								<?php if ($_smarty_tpl->getVariable('allsetting')->value['instagram']!=''){?>Instagram : <?php echo $_smarty_tpl->getVariable('allsetting')->value['instagram'];?>
<br> <?php }?>	

								<div class="col-sm-3">
									<?php  $_smarty_tpl->tpl_vars['datay'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('ymhtml')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['datay']->key => $_smarty_tpl->tpl_vars['datay']->value){
?>
										<br> <?php echo $_smarty_tpl->tpl_vars['datay']->value;?>

									<?php }} ?>
								</div>

							</div>



							<!-- <div class="row">
								Apabila anda mempunyai pertanyaan seputar produk kami, silahkan kontak langsung dengan kami:</p>
								<strong><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
</strong><br />
								<?php echo $_smarty_tpl->getVariable('setting')->value['alamat'];?>
 <?php echo $_smarty_tpl->getVariable('setting')->value['kota'];?>
<br />
								Phone <?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
<br />
								Email <?php echo $_smarty_tpl->getVariable('setting')->value['email'];?>
<br />
								
								<table>
									<tr>
										<td>Y!M : </td>
										<td>&nbsp;</td>
									</tr>
									<?php  $_smarty_tpl->tpl_vars['dataym'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sideym')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['dataym']->key => $_smarty_tpl->tpl_vars['dataym']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['dataym']->key;
?>
									<tr>
										<td>&nbsp;</td>
										<td><a href="ymsgr:sendim?<?php echo $_smarty_tpl->tpl_vars['dataym']->value['ymid'];?>
" border="0"><img src="http://opi.yahoo.com/online?u=<?php echo $_smarty_tpl->tpl_vars['dataym']->value['ymid'];?>
&m=g&t=2" alt="<?php echo $_smarty_tpl->tpl_vars['dataym']->value['nama'];?>
"></a></td>
									</tr>
										<?php }} ?>
										<td>Email: </td>
										<td><a href="mailto:<?php echo $_smarty_tpl->getVariable('setting')->value['email'];?>
"><?php echo $_smarty_tpl->getVariable('setting')->value['email'];?>
</a></td>
									</tr>
								</table>
							</div> -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
    <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>