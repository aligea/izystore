<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 10:18:10
         compiled from "template/001/common/post-news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:194094142354ebed72b23270-60209902%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd973f6626b05ab65f7193a53708e38b09ee9f6e0' => 
    array (
      0 => 'template/001/common/post-news.tpl',
      1 => 1423345588,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '194094142354ebed72b23270-60209902',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center">News List</h2>
<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articlelist')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
  <div class="single-blog-post">
    <h3><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h3>
    <div class="post-meta">
      <ul>
        <li><i class="fa fa-calendar"></i> <?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</li>
      </ul> 
    </div>
    <a href="detailnews.php?id=<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"> <img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['images'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
"> </a>
    <p><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</p>
    <a  class="btn btn-primary"  href="detailnews.php?id=<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
">Read More</a> 
  </div>
<?php }} ?>
  
  <?php $_template = new Smarty_Internal_Template("template/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</div>
