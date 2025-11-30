<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 15:37:02
         compiled from "template/001/common/post-contact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:71546724954ec382e9382c9-28088936%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '79c01e9ee5a179ca7001eb8df174c57ce503259e' => 
    array (
      0 => 'template/001/common/post-contact.tpl',
      1 => 1423346078,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '71546724954ec382e9382c9-28088936',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center">Contact Us</h2>

<!-- isi konten page -->
<div class="single-blog-post">
<div class="row">

Apabila anda mempunyai pertanyaan seputar produk kami, silahkan kontak langsung dengan kami:</p>
<strong><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
</strong><br />
<?php echo $_smarty_tpl->getVariable('setting')->value['alamat'];?>
 <?php echo $_smarty_tpl->getVariable('setting')->value['kota'];?>
<br />
Phone <?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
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

</div>

<!-- isi form contact -->
<div class="row">

</div>

</div>

</div>
