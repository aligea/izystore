<?php /* Smarty version Smarty-3.0.8, created on 2015-10-16 16:40:18
         compiled from "template/001/common/post-detailnews.tpl" */ ?>
<?php /*%%SmartyHeaderCode:75455620c6028562b9-99201956%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '48d854440019863f608203cc115c6cec9d65b1af' => 
    array (
      0 => 'template/001/common/post-detailnews.tpl',
      1 => 1444986916,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '75455620c6028562b9-99201956',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <!-- isi konten page -->
  <div class="single-blog-post">
    <h3><?php echo $_smarty_tpl->getVariable('data')->value['judul'];?>
</h3>
    <div class="post-meta">
      <ul>
        <li><i class="fa fa-calendar"></i> <?php echo $_smarty_tpl->getVariable('tanggal')->value;?>
</li>
      </ul>
    </div>
    <?php if ($_smarty_tpl->getVariable('detnews')->value['adaimage']>0){?>
    <p align="center"><img src="<?php echo $_smarty_tpl->getVariable('images')->value;?>
" /></p>
    <?php }?>
    <?php echo $_smarty_tpl->getVariable('keterangan')->value;?>

  </div>
</div>