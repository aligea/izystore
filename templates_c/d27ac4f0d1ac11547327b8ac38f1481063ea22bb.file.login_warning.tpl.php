<?php /* Smarty version Smarty-3.0.8, created on 2015-10-30 08:39:59
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/login_warning.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1956256332cdf63a7a4-20576220%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd27ac4f0d1ac11547327b8ac38f1481063ea22bb' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/login_warning.tpl',
      1 => 1446194395,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1956256332cdf63a7a4-20576220',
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
    <style type="text/css">
    </style>
    <body>
      <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
      <div class="container">
        <div class="row">
          <div class="col-md-3"> <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> </div>
          <div class="col-md-9 padding-right">
            <h3>Silahkan Login terlebih dahulu!</h3>
            <div>
              <p>Anda harus <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/signin.html" title="">login</a> terlebih dahulu untuk melanjutkan. Jika bukan member , silahkan mendaftar terlebih dahulu.</p>
            </div>
          </div>
        </div>
      </div>
      <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
    </body>
  </html>