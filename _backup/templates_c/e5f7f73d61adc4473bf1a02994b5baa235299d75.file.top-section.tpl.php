<?php /* Smarty version Smarty-3.0.8, created on 2015-10-12 10:35:15
         compiled from "template/001/common/top-section.tpl" */ ?>
<?php /*%%SmartyHeaderCode:137994844754f52e484d1294-60226008%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e5f7f73d61adc4473bf1a02994b5baa235299d75' => 
    array (
      0 => 'template/001/common/top-section.tpl',
      1 => 1425354292,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '137994844754f52e484d1294-60226008',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<script>
$(document).ready(function(){
	$(window).scroll(function(e){
		var headerHeight = $('header').height();
		if(headerHeight < $(window).scrollTop()){
			$('#nav-cart').addClass('stay_on_top');
		}else{
			$('#nav-cart').removeClass('stay_on_top');
		}
	});
});
</script>
<style>
#nav-cart.stay_on_top {
    position: fixed;
    top: 0;
    width: 100%;
    z-index:10;
	background-color:#fff;
}
</style>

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
								<li><a href="<?php echo $_smarty_tpl->getVariable('setting')->value['facebook'];?>
"><i class="fa fa-facebook"></i></a></li>
								<li><a href="<?php echo $_smarty_tpl->getVariable('setting')->value['twitter'];?>
"><i class="fa fa-twitter"></i></a></li>
								<!--<li><a href="#"><i class="fa fa-linkedin"></i></a></li>
								<li><a href="#"><i class="fa fa-dribbble"></i></a></li>
								<li><a href="#"><i class="fa fa-google-plus"></i></a></li>-->
							</ul>
						</div>
					</div>
				</div>
            </div>
		</div><!--/header_top-->
		
        <div class="">
			<div class="container">
				<div class="row">
                	<marquee behavior="scroll"><?php echo $_smarty_tpl->getVariable('runningtext')->value;?>
</marquee>
                </div>
            </div>
        </div>
        
		<div class="header-middle" id="nav-cart"><!--header-middle-->
			<div class="container">
				<div class="row">
					<div class="col-sm-4">
						<div class="logo pull-left">
							<a href="./"><img src="images/home/logo.png" alt="" /></a>
						</div>
					</div>
					<div class="col-sm-8">
						<div class="shop-menu pull-right">
							<ul class="nav navbar-nav">
                            <?php if ($_smarty_tpl->getVariable('is_login')->value==true){?>
								<li><a href="profile.php"><i class="fa fa-user"></i> <?php echo $_smarty_tpl->getVariable('login_customer')->value['nama'];?>
</a></li>
                                <li><a href="invoice.php"><i class="fa fa-list"></i> Invoice</a></li>
								<li><a href="checkout.php"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="cart.php"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge"><?php echo $_smarty_tpl->getVariable('jlh')->value;?>
</span></a></li>
								<li><a href="logout.php"><i class="fa fa-lock"></i> Logout</a></li>
							<?php }else{ ?>
								<li><a href="checkout.php"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="cart.php"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge"><?php echo $_smarty_tpl->getVariable('jlh')->value;?>
</span></a></li>
								<li><a href="signin.php"><i class="fa fa-lock"></i> Login</a></li>
                            <?php }?>
                            </ul>
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-middle-->
	
		<div class="header-bottom"><!--header-bottom-->
			<div class="container">
				<div class="row">
					<div class="col-sm-9">
						<div class="navbar-header">
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<div class="mainmenu pull-left">
							<ul class="nav navbar-nav collapse navbar-collapse">
                            <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topnav')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                            	<?php if ($_smarty_tpl->tpl_vars['data']->value['jlh']>0){?>
                                    <li class="dropdown"><a href="<?php echo $_smarty_tpl->tpl_vars['data']->value['url'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
<i class="fa fa-angle-down"></i></a>
                                        <ul role="menu" class="sub-menu">
                                        	<?php  $_smarty_tpl->tpl_vars['sub'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['data']->value['submenu']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['sub']->key => $_smarty_tpl->tpl_vars['sub']->value){
?>
                                            	<li><a href="<?php echo $_smarty_tpl->tpl_vars['sub']->value[1];?>
"><?php echo $_smarty_tpl->tpl_vars['sub']->value[0];?>
</a></li>
                                            <?php }} ?>
                                        </ul>
                                    </li> 
                                <?php }else{ ?>
                                	<li><a href="<?php echo $_smarty_tpl->tpl_vars['data']->value['url'];?>
" class="active--"><?php echo $_smarty_tpl->tpl_vars['data']->value['name'];?>
</a></li>
                                <?php }?>
                            	
                            <?php }} ?>
							</ul>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="search_box pull-right">
                        <form id="frmsearch" action="search.php" method="get">
							<input type="text" placeholder="Search" name="search" id="search"/>
                        </form>    
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-bottom-->
	</header><!--/header-->
