<?php /* Smarty version Smarty-3.0.8, created on 2015-11-02 04:03:18
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eElectronics/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:294885636e0867e8e05-83876987%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '260f265d5c214d280f9ef50de7456a89f8093cfa' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eElectronics/index.tpl',
      1 => 1445853767,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '294885636e0867e8e05-83876987',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $_smarty_tpl->getVariable('meta_title')->value;?>
</title>
    
<meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_description')->value;?>
" />
<meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_keyword')->value;?>
" />
    
    <link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/animate.css" rel="stylesheet">
    
<link rel="icon" type="image/png" href="<?php echo $_smarty_tpl->getVariable('favico')->value;?>
" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
'/>
<link rel="icon" href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
' type="image/x-icon" />
<link rel="shortcut icon" href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
' type="image/x-icon" />
    
    <!-- Google Fonts -->
    <link href='http://fonts.googleapis.com/css?family=Titillium+Web:400,200,300,700,600' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Roboto+Condensed:400,700,300' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Raleway:400,100' rel='stylesheet' type='text/css'>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/font-awesome-4.4.0/css/font-awesome.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/owl.carousel.css">
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/responsive.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    
    <!-- Latest jQuery form server -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-1.9.1.min.js"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/script.js"></script>
    
    <!-- Bootstrap JS form CDN -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/bootstrap-3.3.5-dist/js/bootstrap.min.js"></script>
    
    <?php echo $_smarty_tpl->getVariable('allsettings')->value['script_head'];?>

  </head>
  <body>
   
    <div class="header-area">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="user-menu animated lightSpeedIn">
                        <ul>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/profile.html"><i class="fa fa-user"></i> My Account</a></li>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html"><i class="fa fa-user"></i> My Cart</a></li>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/checkout.html"><i class="fa fa-user"></i> Checkout</a></li>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/signin.html"><i class="fa fa-user"></i> Login</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="header-right">
                        <!--<ul class="list-unstyled list-inline">
                            <li class="dropdown dropdown-small">
                                <a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" href="#"><span class="key">currency :</span><span class="value">USD </span><b class="caret"></b></a>
                                <ul class="dropdown-menu">
                                    <li><a href="#">USD</a></li>
                                    <li><a href="#">INR</a></li>
                                    <li><a href="#">GBP</a></li>
                                </ul>
                            </li>

                            <li class="dropdown dropdown-small">
                                <a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" href="#"><span class="key">language :</span><span class="value">English </span><b class="caret"></b></a>
                                <ul class="dropdown-menu">
                                    <li><a href="#">English</a></li>
                                    <li><a href="#">French</a></li>
                                    <li><a href="#">German</a></li>
                                </ul>
                            </li>
                        </ul>-->
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End header area -->
 
    <div class="site-branding-area">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="logo">
                        <h1><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
"><img  src="<?php echo $_smarty_tpl->getVariable('logo')->value;?>
" class="img-responsive" alt="<?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
" /></a></h1>
                    </div>
                </div>
                
                <div class="col-sm-6">
                    <div class="shopping-item">
                        <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html">Cart - <span class="cart-amunt cart-subtotal">$800</span> <i class="fa fa-shopping-cart"></i> <span class="product-count cart-jumlah_item">5</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End site branding area -->
    
    <div class="mainmenu-area">
        <div class="container">
            <div class="row">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div> 
                <div class="navbar-collapse collapse">
                    <ul class="nav navbar-nav">
                        <li class="active"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
">Home</a></li>
                        <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Our Products</a></li>
                        <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/abput.html">Single product</a></li>
                        <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html">Cart</a></li>
                        <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/checkout.html">Checkout</a></li>
                        <li><a href="#">Category</a></li>
                        <li><a href="#">Others</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>  
            </div>
        </div>
    </div> <!-- End mainmenu area -->

    <!--<div class="slider-area">
        <div class="zigzag-bottom"></div>
        <div id="slide-list" class="carousel carousel-fade slide" data-ride="carousel">
            
            <div class="slide-bulletz">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <ol class="carousel-indicators slide-indicators">
                                <li data-target="#slide-list" data-slide-to="0" class="active"></li>
                                <li data-target="#slide-list" data-slide-to="1"></li>
                                <li data-target="#slide-list" data-slide-to="2"></li>
                            </ol>                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-inner" role="listbox">
                <div class="item active">
                    <div class="single-slide">
                        <div class="slide-bg slide-one"></div>
                        <div class="slide-text-wrapper">
                            <div class="slide-text">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6 col-md-offset-6">
                                            <div class="slide-content">
                                                <h2>We are awesome</h2>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Consequuntur, dolorem, excepturi. Dolore aliquam quibusdam ut quae iure vero exercitationem ratione!</p>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi ab molestiae minus reiciendis! Pariatur ab rerum, sapiente ex nostrum laudantium.</p>
                                                <a href="" class="readmore">Learn more</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-slide">
                        <div class="slide-bg slide-two"></div>
                        <div class="slide-text-wrapper">
                            <div class="slide-text">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6 col-md-offset-6">
                                            <div class="slide-content">
                                                <h2>We are great</h2>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe aspernatur, dolorum harum molestias tempora deserunt voluptas possimus quos eveniet, vitae voluptatem accusantium atque deleniti inventore. Enim quam placeat expedita! Quibusdam!</p>
                                                <a href="" class="readmore">Learn more</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="single-slide">
                        <div class="slide-bg slide-three"></div>
                        <div class="slide-text-wrapper">
                            <div class="slide-text">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6 col-md-offset-6">
                                            <div class="slide-content">
                                                <h2>We are superb</h2>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolores, eius?</p>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Deleniti voluptates necessitatibus dicta recusandae quae amet nobis sapiente explicabo voluptatibus rerum nihil quas saepe, tempore error odio quam obcaecati suscipit sequi.</p>
                                                <a href="" class="readmore">Learn more</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>  
        <style>
        .slide-one {
			background-image: url("<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/slide-1.jpg");
		}
        .slide-two {
			background-image: url("<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/slide-2.jpg");
		}
        .slide-three {
			background-image: url("<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/slide-3.jpg");
		}
        </style>      
    </div>--> <!-- End slider area -->
    
    <section id="slider"><!--slider-->
  <div class="container">
    <div class="row">
      <div class="col-sm-12">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['itemBanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['itemBanner']->key => $_smarty_tpl->tpl_vars['itemBanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['itemBanner']->key;
?>
            <li data-target="#slider-carousel" data-slide-to="<?php echo $_smarty_tpl->getVariable('index')->value;?>
" <?php if ($_smarty_tpl->getVariable('index')->value==0){?> class="active" <?php }?>></li>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?>
          </ol>
          <div class="carousel-inner"> <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['bannerobjek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bannerobjek']->key => $_smarty_tpl->tpl_vars['bannerobjek']->value){
?>
            <div class="item <?php if ($_smarty_tpl->getVariable('index')->value==0){?> active <?php }?>" style="padding-left:0;" align="center"> 
            	<a class="fancybox" rel="gallery1" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
" title="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
"> 
                  <img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/imgbanner.php?file=<?php echo str_replace('..','[baseurlroot]',$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
" original="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['bannerobjek']->value['banner']);?>
"> 
                </a> 
            </div>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?> </div>
          <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> </div>
      </div>
    </div>
  </div>
  
  <!-- Add mousewheel plugin (this is optional) --> 
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/lib/jquery.mousewheel-3.0.6.pack.js"></script> 
  
  <!-- Add fancyBox -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 
  
  <!-- Optionally add helpers - button, thumbnail and/or media -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.css?v=1.0.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.js?v=1.0.5"></script> 
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-media.js?v=1.0.6"></script>
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.css?v=1.0.7" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.js?v=1.0.7"></script> 
  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script> 
</section>
<!--/slider-->

    
    <div class="promo-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="single-promo">
                        <i class="fa fa-refresh"></i>
                        <p>30 Days return</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-promo">
                        <i class="fa fa-truck"></i>
                        <p>Free shipping</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-promo">
                        <i class="fa fa-lock"></i>
                        <p>Secure payments</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-promo">
                        <i class="fa fa-gift"></i>
                        <p>New products</p>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End promo area -->
    
    <div class="maincontent-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="latest-product">
                        <h2 class="section-title">Latest Products</h2>
                        <div class="product-carousel">
                        <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('latestproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>
                            <div class="single-product">
                                <div class="product-f-image">
                                	<?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['product']->value['images']), null, null);?>
                                    <?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('..',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('img')->value), null, null);?>
                                    <img src="<?php echo $_smarty_tpl->getVariable('img')->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
">
                                    <div class="product-hover">
                                        <a href="javascript:void(0);" class="add-to-cart-link" onClick="addItemToCart('<?php echo $_smarty_tpl->tpl_vars['product']->value['id'];?>
')"><i class="fa fa-shopping-cart"></i> Add to cart</a>
                                        <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html" class="view-details-link"><i class="fa fa-link"></i> See details</a>
                                    </div>
                                </div>
                                
                                <h2><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</a></h2>
                                
                                <div class="product-carousel-price">
                                <?php if ($_smarty_tpl->tpl_vars['product']->value['spesial']>0){?>
                                    <ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['special']);?>
</ins> <del>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</del>
                                <?php }else{ ?>
                                	<ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</ins>
                                <?php }?>    
                                </div> 
                            </div>
                        <?php }} ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End main content area -->
    
    <div class="brands-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="brand-wrapper">
                        <h2 class="section-title">Brands</h2>
                        <div class="brand-list">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__1.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__2.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__3.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__4.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__1.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__2.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__3.jpg" alt="">
                            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/services_logo__4.jpg" alt="">                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End brands area -->
    
    <div class="product-widget-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Top Sellers</h2>
                        <a href="" class="wid-view-more">View All</a>
                     <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('bestsellerproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>   
                        <div class="single-wid-product">
                            <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html">
                            	<?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['product']->value['images']), null, null);?>
                                <?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('..',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('img')->value), null, null);?>
                            	<img src="<?php echo $_smarty_tpl->getVariable('img')->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" class="product-thumb">
                            </a>
                            <h2><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</a></h2>
                            <div class="product-wid-price">
                            <?php if ($_smarty_tpl->tpl_vars['product']->value['spesial']>0){?>
                                <ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</ins> <del>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</del>
                            <?php }else{ ?>
                            	<ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</ins>
                            <?php }?>    
                            </div>                            
                        </div>
                     <?php }} ?> 
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Recently Viewed</h2>
                        <a href="#" class="wid-view-more">View All</a>
                     <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('featuredproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>   
                        <div class="single-wid-product">
                            <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html">
                            	<?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['product']->value['images']), null, null);?>
                                <?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('..',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('img')->value), null, null);?>
                            	<img src="<?php echo $_smarty_tpl->getVariable('img')->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" class="product-thumb">
                            </a>
                            <h2><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</a></h2>
                            <div class="product-wid-price">
                            <?php if ($_smarty_tpl->tpl_vars['product']->value['spesial']>0){?>
                                <ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</ins> <del>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</del>
                            <?php }else{ ?>
                            	<ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</ins>
                            <?php }?>    
                            </div>                            
                        </div>
                     <?php }} ?> 
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-product-widget">
                        <h2 class="product-wid-title">Top New</h2>
                        <a href="#" class="wid-view-more">View All</a>
                     <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topnewproducts')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>   
                        <div class="single-wid-product">
                            <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html">
                            	<?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->tpl_vars['product']->value['images']), null, null);?>
                                <?php $_smarty_tpl->tpl_vars['img'] = new Smarty_variable(str_replace('..',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('img')->value), null, null);?>
                            	<img src="<?php echo $_smarty_tpl->getVariable('img')->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" class="product-thumb">
                            </a>
                            <h2><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</a></h2>
                            <div class="product-wid-price">
                            <?php if ($_smarty_tpl->tpl_vars['product']->value['spesial']>0){?>
                                <ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</ins> <del>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</del>
                            <?php }else{ ?>
                            	<ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</ins>
                            <?php }?>    
                            </div>                            
                        </div>
                     <?php }} ?> 
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End product widget area -->
    
    <div class="footer-top-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="footer-about-us">
                        <h2><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</h2>
                        <p><?php echo $_smarty_tpl->getVariable('allsettings')->value['pengumuman'];?>
</p>
                        <div class="footer-social">
                        <?php if ($_smarty_tpl->getVariable('allsettings')->value['facebook']!=''){?>
                            <a href="<?php echo $_smarty_tpl->getVariable('allsettings')->value['facebook'];?>
" title="Facebook" target="_blank"><i class="fa fa-facebook"></i></a>
                        <?php }?>   
                        <?php if ($_smarty_tpl->getVariable('allsettings')->value['twitter']!=''){?>
                            <a href="<?php echo $_smarty_tpl->getVariable('allsettings')->value['twitter'];?>
" title="Twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                        <?php }?>   
                        <?php if ($_smarty_tpl->getVariable('allsettings')->value['instagram']!=''){?>
                            <a href="<?php echo $_smarty_tpl->getVariable('allsettings')->value['instagram'];?>
" title="Instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                        <?php }?>   
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="footer-menu">
                        <h2 class="footer-wid-title">User Navigation </h2>
                        <ul>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/profile.html">My account</a></li>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/invoice.html">Order history</a></li>
                        </ul>                        
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="footer-menu">
                        <h2 class="footer-wid-title">Categories</h2>
                        <ul>
                        <?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacatproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
?>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
</a></li>
                        <?php }} ?>
                        </ul>                        
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="footer-menu">
                        <h2 class="footer-wid-title"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/news">Recent Blog</a></h2>
                        <ul>
                        <?php  $_smarty_tpl->tpl_vars['news'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalastnews')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['news']->key => $_smarty_tpl->tpl_vars['news']->value){
?>
                            <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/news/<?php echo $_smarty_tpl->tpl_vars['news']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['news']->value['name'];?>
</a></li>
                        <?php }} ?>
                        </ul>                        
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End footer top area -->
    
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="copyright">
                        <p>&copy; 2015 <?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
. All Rights Reserved. Developed  by <a href="http://izywebstore.com" target="_blank">izywebstore.com</a></p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="footer-card-icon">
                        <i class="fa fa-cc-discover"></i>
                        <i class="fa fa-cc-mastercard"></i>
                        <i class="fa fa-cc-paypal"></i>
                        <i class="fa fa-cc-visa"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End footer bottom area -->
   
<!-- Our script -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery.number.min.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/izycart.js"></script>
<!--<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/uiwidget.js"></script>-->
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/numeral.min.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/toastr/toastr.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/toastr/toastr.min.css">

    <!-- jQuery sticky menu -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/owl.carousel.min.js"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery.sticky.js"></script>
    
    <!-- jQuery easing -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery.easing.1.3.min.js"></script>
    
    <!-- Main Script -->
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/main.js"></script>
  </body>
</html>