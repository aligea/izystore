<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 15:38:26
         compiled from "template/001/detailproduct.tpl" */ ?>
<?php /*%%SmartyHeaderCode:152050893754ec3882f401d1-56295380%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '111d5a3b3fb3e5f902b3b1f4738cfe06499d4333' => 
    array (
      0 => 'template/001/detailproduct.tpl',
      1 => 1423346674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '152050893754ec3882f401d1-56295380',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</head><!--/head-->

<body>
	<?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-section.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
	    
	<section>
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-catproducts.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
				</div>
				
				<div class="col-sm-9 padding-right">
                    <?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/post-detailproduct.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
				</div>
			</div>
		</div>
	</section>
    
    <?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-section.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
    
    <?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/javascript.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
  
</body>
</html>