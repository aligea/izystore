<?php /* Smarty version Smarty-3.0.8, created on 2016-02-13 09:42:44
         compiled from "templates/eshopper/common/top-body.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2072256befa94aff487-57502793%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '588d1687ab366e382cb1646d84d5822c0f60c317' => 
    array (
      0 => 'templates/eshopper/common/top-body.tpl',
      1 => 1455356553,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2072256befa94aff487-57502793',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="overlay-loader" id="loader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
<header id="header"><!--header-->
  <div class="header_top"><!--header_top-->
    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <div class="contactinfo">
            <ul class="nav nav-pills">
              <li><a href="#"><i class="fa fa-phone"></i> <?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
</a></li>
              <li><a href="#"><i class="fa fa-envelope"></i> <?php echo $_smarty_tpl->getVariable('setting')->value['email'];?>
</a></li>
            </ul>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="social-icons pull-right">
            <ul class="nav navbar-nav">
              <?php if ($_smarty_tpl->getVariable('setting')->value['facebook']!=''){?><li><a href="<?php echo $_smarty_tpl->getVariable('setting')->value['facebook'];?>
"><i class="fa fa-facebook"></i></a></li><?php }?>
              <?php if ($_smarty_tpl->getVariable('setting')->value['twitter']!=''){?><li><a href="<?php echo $_smarty_tpl->getVariable('setting')->value['twitter'];?>
"><i class="fa fa-twitter"></i></a></li><?php }?>
              <?php if ($_smarty_tpl->getVariable('allsetting')->value['instagram']!=''){?><li><a href="<?php echo $_smarty_tpl->getVariable('allsettings')->value['instagram'];?>
"><i class="fa fa-instagram"></i></a></li><?php }?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/header_top-->
  
  <div class="container">
    <div class="row">
      <marquee behavior="scroll">
      <?php echo $_smarty_tpl->getVariable('runningtext')->value;?>

      </marquee>
    </div>
  </div>
  
  <!--/header-middle-->
  
  <div class="header-bottom"><!--header-bottom-->
    <div class="container">
      <div class="row">
        <div class="col-sm-9">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
          </div>
          <div class="mainmenu pull-left">
            <ul class="nav navbar-nav collapse navbar-collapse">
              <!-- menu diurutkan dari urutan terkecil -->
              <?php  $_smarty_tpl->tpl_vars['nav'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topnav')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['nav']->key => $_smarty_tpl->tpl_vars['nav']->value){
?>
                <?php if (isset($_smarty_tpl->tpl_vars['nav']->value['child'])){?>
                  <li>
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $_smarty_tpl->tpl_vars['nav']->value['name'];?>
 <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                      <?php  $_smarty_tpl->tpl_vars['child'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nav']->value['child']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['child']->key => $_smarty_tpl->tpl_vars['child']->value){
?>
                        <li class="none"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['child']->value['url'];?>
"><?php echo $_smarty_tpl->tpl_vars['child']->value['name'];?>
</a></li>
                      <?php }} ?>
                      </ul>
                  </li>
                <?php }else{ ?>
                  <li><a class="" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['nav']->value['url'];?>
"><?php echo $_smarty_tpl->tpl_vars['nav']->value['name'];?>
</a></li>
                <?php }?>
              <?php }} ?>
            </ul>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="search_box pull-right">
            <form id="frmsearch" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/search" method="get" class="">
              <input type="text" placeholder="Search" name="q" id="q" value="<?php echo $_smarty_tpl->getVariable('searchq')->value;?>
"/> <br>
              <input type="hidden" name="order" value="<?php echo $_GET['order'];?>
">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/header-bottom--> 
</header>
<!--/header-->