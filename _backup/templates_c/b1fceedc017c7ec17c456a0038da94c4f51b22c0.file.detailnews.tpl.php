<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 10:24:36
         compiled from "template/001/detailnews.tpl" */ ?>
<?php /*%%SmartyHeaderCode:95458901054ebeef4d9be22-35861575%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b1fceedc017c7ec17c456a0038da94c4f51b22c0' => 
    array (
      0 => 'template/001/detailnews.tpl',
      1 => 1423347748,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '95458901054ebeef4d9be22-35861575',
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
                    <?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/post-detailnews.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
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