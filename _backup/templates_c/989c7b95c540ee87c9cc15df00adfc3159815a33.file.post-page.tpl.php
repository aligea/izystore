<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 15:36:57
         compiled from "template/001/common/post-page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:176764705254ec382998e4d5-66956467%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '989c7b95c540ee87c9cc15df00adfc3159815a33' => 
    array (
      0 => 'template/001/common/post-page.tpl',
      1 => 1423343740,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '176764705254ec382998e4d5-66956467',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center"><?php echo $_smarty_tpl->getVariable('page')->value['title'];?>
</h2>

<!-- isi konten page -->
<div class="single-blog-post">
    <?php echo $_smarty_tpl->getVariable('page')->value['content'];?>

</div>

</div>
