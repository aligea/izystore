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
					<li><a class="" href="{$baseurl}/products">Products</a></li>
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
	<!-- dipake selain home -->
	<!-- <div class="row">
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
	</div> -->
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