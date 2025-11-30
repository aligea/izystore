<?php /* Smarty version Smarty-3.0.8, created on 2015-10-28 04:03:55
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:106155630492b80fa04-14512276%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a50d5a5b5808cb7a4b5da3284ac282d8a4a14eb9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/news.tpl',
      1 => 1445402777,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '106155630492b80fa04-14512276',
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
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
				</div>
				
				<div class="col-sm-9 padding-right">
                    <?php if (empty($_smarty_tpl->getVariable('alias',null,true,false)->value)){?>
					  <div class="blog-post-area">
					    <h2 class="title text-center">News List</h2>
						  <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articlelist')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
					    <div class="row item-news">
						    <div class="col-sm-4">
						      <a href="news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
"> <img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['images'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
" class="img-responsive img-thumbnail"> </a>
						    </div>
						    <div class="col-sm-8">
						      <h3 class="judul_news"><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h3>
						      <div class="post-meta">
						        <ul>
						          <li><i class="fa fa-calendar"></i> <?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
</li>
						        </ul> 
						      </div>
						      <p><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</p>
						      <a  class="btn btn-primary"  href="news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
">Read More</a><br>
						    </div>
					    </div>
						  <?php }} ?>
					  <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
					  </div>
					<?php }else{ ?>
					<div class="blog-post-area">
					  <!-- isi konten page -->
					  <div class="single-blog-post">
					    <h3><?php echo $_smarty_tpl->getVariable('articlelist')->value['judul'];?>
</h3>
					    <div class="post-meta">
					      <ul>
					        <li><i class="fa fa-calendar"></i> <?php echo $_smarty_tpl->getVariable('articlelist')->value['tanggal'];?>
</li>
					      </ul>
					    </div>
					    <?php if (!empty($_smarty_tpl->getVariable('articlelist',null,true,false)->value['images'])){?>
					    <p align="center"><img src="../<?php echo $_smarty_tpl->getVariable('articlelist')->value['images'];?>
" alt="<?php echo $_smarty_tpl->getVariable('articlelist')->value['judul'];?>
"  class="img-responsive img-thumnail" ></p>
					    <?php }?>
					    <?php echo $_smarty_tpl->getVariable('articlelist')->value['keterangan'];?>

					  </div>
					</div>
					<?php }?>
				</div>
			</div>
		</div>
		<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
	<style type="text/css">
	.judul_news{
		padding: 0;
		margin: 0;
		margin-bottom: 5px;
	}

	.item-news{
		margin-bottom: 10px;
		border-bottom: 1px solid #ccc;
		padding-bottom: 20px;
	}

	</style>
	</body>
	</html>