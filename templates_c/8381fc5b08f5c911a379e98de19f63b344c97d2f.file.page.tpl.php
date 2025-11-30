<?php /* Smarty version Smarty-3.0.8, created on 2015-10-28 04:00:09
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1624656304849a6c841-70206550%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8381fc5b08f5c911a379e98de19f63b344c97d2f' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/page.tpl',
      1 => 1445425598,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1624656304849a6c841-70206550',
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
        <h2 class="title text-center"> <?php echo $_smarty_tpl->getVariable('detailpage')->value['title'];?>
 </h2>
        <!-- isi konten page -->
        <div class="single-blog-post"> <?php echo $_smarty_tpl->getVariable('detailpage')->value['content'];?>
 </div>
      </div>
    </div>
  </div>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>
