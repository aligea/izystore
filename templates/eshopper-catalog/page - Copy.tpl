<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{$meta_description}" />
    <meta name="keywords" content="{$meta_keyword}" />
    <meta name="author" content="izywebstore">
    
    <title>{$meta_title}</title>
    
    <link href="{$baseurl}/templates/{$path_user}/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{$baseurl}/templates/{$path_user}/assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="{$baseurl}/templates/{$path_user}/assets/css/prettyPhoto.css" rel="stylesheet">
    <link href="{$baseurl}/templates/{$path_user}/assets/css/price-range.css" rel="stylesheet">
    <link href="{$baseurl}/templates/{$path_user}/assets/css/animate.css" rel="stylesheet">
	<link href="{$baseurl}/templates/{$path_user}/assets/css/main.css" rel="stylesheet">
	<link href="{$baseurl}/templates/{$path_user}/assets/css/responsive.css" rel="stylesheet">
    <link href="{$baseurl}/templates/{$path_user}/assets/css/style.css" rel="stylesheet">
    
    <!--[if lt IE 9]>
    <script src="{$baseurl}/templates/{$path_user}/assets/js/html5shiv.js"></script>
    <script src="{$baseurl}/templates/{$path_user}/assets/js/respond.min.js"></script>
    <![endif]-->       
    
    <link rel="icon" type="image/png" href="{$favico}" />
    <link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{$favico}'/>
    <link rel="icon" href='{$favico}' type="image/x-icon" />
    <link rel="shortcut icon" href='{$favico}' type="image/x-icon" />
    
    <script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.js"></script>
    <script src="{$baseurl}/templates/{$path_user}/assets/js/script.js"></script>

	{$allsettings.script_head}
</head>

<body>

	<header id="header"><!--header-->
		<div class="header_top"><!--header_top-->
			<div class="container">
				<div class="row">
					<div class="col-sm-6">
						<div class="contactinfo">
							<ul class="nav nav-pills">
								<li><a href="#"><i class="fa fa-phone"></i> {$setting.telpon}</a></li>
								<li><a href="#"><i class="fa fa-envelope"></i> {$setting.email}</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="social-icons pull-right">
							<ul class="nav navbar-nav">
								<li><a href="{$setting.facebook}"><i class="fa fa-facebook"></i></a></li>
								<li><a href="{$setting.twitter}"><i class="fa fa-twitter"></i></a></li>
								<!--<li><a href="#"><i class="fa fa-linkedin"></i></a></li>
								<li><a href="#"><i class="fa fa-dribbble"></i></a></li>
								<li><a href="#"><i class="fa fa-google-plus"></i></a></li>-->
							</ul>
						</div>
					</div>
				</div>
            </div>
		</div><!--/header_top-->
		
			<div class="container">
				<div class="row">
                	<marquee behavior="scroll">{$runningtext}</marquee>
                </div>
            </div>
        
		<div class="header-middle" id="nav-cart"><!--header-middle-->
			<div class="container">
				<div class="row">
					<div class="col-sm-4">
						<div class="logo pull-left">
							<a href="{$baseurl}"><img  src="{$logo}" class="img-responsive" alt="{$setting.nama}" /></a>
						</div>
					</div>
					<div class="col-sm-8">
						<div class="shop-menu pull-right">
							<ul class="nav navbar-nav">
                            {if $is_login == true}
								<li><a href="{$baseurl}/profile.html"><i class="fa fa-user"></i> {$login_customer.nama}</a></li>
                                <li><a href="{$baseurl}/invoice.html"><i class="fa fa-list"></i> Invoice</a></li>
								<li><a href="{$baseurl}/checkout.html"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{$baseurl}/cart.html"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge">{$jlh}</span></a></li>
								<li><a href="{$baseurl}/logout.html"><i class="fa fa-lock"></i> Logout</a></li>
							{else}
								<li><a href="{$baseurl}/checkout.html"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{$baseurl}/cart.html"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge">{$jlh}</span></a></li>
								<li><a href="{$baseurl}/signin.html"><i class="fa fa-lock"></i> Login</a></li>
                            {/if}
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
                              <li><a class="" href="{$baseurl}">Home</a></li>
                              <li><a class="" href="{$baseurl}/page/about">About Us</a></li>
                              <li><a class="" href="{$baseurl}/product-list">Products</a></li>
                              <li><a class="" href="{$baseurl}/page/howto">How To Shop</a></li>
                              <li><a class="" href="{$baseurl}/news">News</a></li>
                              <li><a class="" href="{$baseurl}/contact">Contact</a></li>
                              <li><a class="" href="{$baseurl}/page/welcome">Promo</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="search_box pull-right">
                        <form id="frmsearch" action="{$baseurl}/search" method="get">
							<input type="text" placeholder="Search" name="q" id="q"/>
                        </form>    
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-bottom-->
	</header><!--/header-->

	
	<section id="slider"><!--slider-->
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div id="slider-carousel" class="carousel slide" data-ride="carousel">
						<ol class="carousel-indicators">
                        {$index = 0}
                        {foreach from=$allbanner.atas key=myId item=itemBanner}
							<li data-target="#slider-carousel" data-slide-to="{$index}" {if $index==0} class="active" {/if}></li>
							{$index = $index + 1}
                        {/foreach}
						</ol>
						
						<div class="carousel-inner">
                        {$index = 0}
                        {foreach from=$allbanner.atas item=bannerobjek}
							<div class="item {if $index==0} active {/if}" style="padding-left:0;" align="center">
                        		<a class="fancybox" rel="gallery1" href="{str_replace('[baseurlroot]', $baseurl, $bannerobjek.banner)}" title="{$bannerobjek.title}">
                                    <img class="img-responsive" src="{$bannerobjek.imgbanner}" alt="{$bannerobjek.title}" original="{str_replace('[baseurlroot]', $baseurl, $bannerobjek.banner)}">
           						</a>
                            </div>
                            {$index = $index + 1}
						{/foreach}	
							
						</div>
						
						<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
							<i class="fa fa-angle-left"></i>
						</a>
						<a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
							<i class="fa fa-angle-right"></i>
						</a>
					</div>
					
				</div>
			</div>
		</div>
	
<!-- Add mousewheel plugin (this is optional) -->
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/lib/jquery.mousewheel-3.0.6.pack.js"></script>

<!-- Add fancyBox -->
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script>

<!-- Optionally add helpers - button, thumbnail and/or media -->
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.css?v=1.0.5" type="text/css" media="screen" />
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-buttons.js?v=1.0.5"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-media.js?v=1.0.6"></script>

<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.css?v=1.0.7" type="text/css" media="screen" />
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/helpers/jquery.fancybox-thumbs.js?v=1.0.7"></script>

<script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>

    </section><!--/slider-->
    
	<section>
		<div class="container">
			<div class="row">
				<div class="col-md-3">
					
					<div class="left-sidebar">
						<h2>Category</h2>
						<div id="accordian" class="panel-group category-products"><!--category-productsr-->
						    {foreach from=$kategory item=data}
						    <div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="product-list.php?cat={$data.id}">{$data['name']}</a></h4>
								</div>
							</div>
							{/foreach}
                         
                                                    	
                            
						</div><!--/category-products-->
					
						<!--shipping
						<div class="shipping text-center">
							<img src="images/banner-1.jpg" alt="" />
						</div><!--/shipping-->
					
					</div>
                    
				</div>
				
				<div class="col-md-9 padding-right">
                   <div class="blog-post-area">
  <h2 class="title text-center">About Us</h2>

<!-- isi konten page -->
<div class="single-blog-post">
    <p><font face="Arial"><b><font style="font-size: 11pt">Welcome</font></b><font style="font-size: 11pt"> to our online hydroponics shop and gardening information resource. </font> </font></p> <p><font face="Arial" style="font-size: 11pt">Hydroponics the growing of plants without soil, has developed from the findings of experiments carried out to determine what substances make plants grow and the composition of plants. Such work on plant constituents dates back as early as the 1600s. However, plants were being grown in a soil less culture far earlier than this. Hydroponics is at least as ancient as the pyramids. A primitive form has been carried on in Kashmir for centuries. <br> The process of hydroponics growing in our oceans goes back to about the time the earth was created. Hydroponic growing preceded soil growing. But as a farming tool, many believe it started in the ancient city of Babylon with its famous hanging gardens, which are listed as one of the Seven Wonders of the Ancient World, and was probably one of the first successful attempts to grow plants hydroponically.<br> Many gardening writers have suggested that the Hanging Gardens of Babylon were in fact an elaborate hydroponic system, into which fresh water rich in oxygen and nutrients was regularly pumped.</font></p> <p><font face="Arial" style="font-size: 11pt">Our aim is to provide the home grower with the best tools available for today’s hydroponics horticulture, along with the information needed to apply our products to their highest potential. We believe in scalability, so why not give us a call we will guide you through our unbeatable range of hydroponics systems, grow media, plant nutrient, propagating accessories. Contact us today, we are positive that we can get you growing! </font></p> <p><font face="Arial" style="font-size: 11pt">Experience has taught us that an exceptional level of service combined with excellent industry knowledge and consistently low prices means that our customers are always pleased they discovered Hydroponics shop. Browse our easy to use online grow shop, you will be surprised at our extensive selection of indoor hydroponics gardening equipment.</font></p> <p><font face="Arial"><b><font style="font-size: 11pt">All</font></b><font style="font-size: 11pt"> products featured within our catalogue have been carefully selected from the worlds leading manufacturers of hydroponics equipment. At Hydrozoneponic.com, with only a few clicks, you can buy everything necessary for successful horticulture including hydroponics kits, liquid fertilizers and much more.</font></font></p><p><strong><font face="Arial" style="font-size: 11pt"> </font></strong><font face="Arial" style="font-size: 11pt"><b>Ordering</b> from us is very simple as there are several quick and easy methods - <b>secure</b> online ordering, grow shop purchase, phone, fax, email or post. Contact us today for more information. </font></p>
</div>

</div>--/recommended_items-->
				</div>
			</div>
		</div>
	</section>
    
	<footer id="footer"><!--Footer-->

		<div class="footer-bottom">
			<div class="container">
				<div class="row">
					<p class="pull-left">Copyright © 2015 {$setting.nama}. All rights reserved.</p>
					<p class="pull-right">Powered  by <span><a target="_blank" href="http://izywebstore.com">IzywebStore.com</a></span></p>
				</div>
			</div>
		</div>
		
	</footer><!--/Footer-->
    

<script src="{$baseurl}/templates/{$path_user}/assets/js/bootstrap.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.scrollUp.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.prettyPhoto.js"></script>

<!-- Our script -->
<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.number.min.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/izycart.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/uiwidget.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/numeral.min.js"></script>

<!-- jQuery Busy -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/jquery-busy/v1.06/jquery.busy.js"></script>


<!-- jQuery Noty -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/noty/packaged/jquery.noty.packaged.min.js"></script>

<!-- validation engine -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css">


<!-- jQuery UI -->
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/jquery-ui-1.9.2.custom/js/jquery-ui-1.9.2.custom.min.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/jquery-ui-1.9.2.custom/css/ui-lightness/jquery-ui-1.9.2.custom.min.css">

{$allsettings.script_body}
  
</body>
</html>