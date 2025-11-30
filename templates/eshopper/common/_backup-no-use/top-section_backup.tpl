{literal}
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
{/literal}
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
		
        <div class="">
			<div class="container">
				<div class="row">
                	<marquee behavior="scroll">{$runningtext}</marquee>
                </div>
            </div>
        </div>
        
		<div class="header-middle" id="nav-cart"><!--header-middle-->
			<div class="container">
				<div class="row">
					<div class="col-sm-4">
						<div class="logo pull-left">
							<a href="{$baseurl}"><img src="{$logo}" alt="{$setting.nama}" /></a>
						</div>
					</div>
					<div class="col-sm-8">
						<div class="shop-menu pull-right">
							<ul class="nav navbar-nav">
                            {if $is_login == true}
								<li><a href="{$baseurl}/profile"><i class="fa fa-user"></i> {$login_customer.nama}</a></li>
                                <li><a href="{$baseurl}/invoice"><i class="fa fa-list"></i> Invoice</a></li>
								<li><a href="{$baseurl}/checkout"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{$baseurl}/cart"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge">{$jlh}</span></a></li>
								<li><a href="{$baseurl}/logout"><i class="fa fa-lock"></i> Logout</a></li>
							{else}
								<li><a href="{$baseurl}/checkout"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{$baseurl}/cart"><i class="fa fa-shopping-cart"></i> Cart <span id="jlhbarang" class="badge">{$jlh}</span></a></li>
								<li><a href="{$baseurl}/signin"><i class="fa fa-lock"></i> Login</a></li>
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
                            {foreach from=$topnav item=data}
                            	{if $data.jlh > 0}
                                    <li class="dropdown"><a href="{$data.url}">{$data.name}<i class="fa fa-angle-down"></i></a>
                                        <ul role="menu" class="sub-menu">
                                        	{foreach from=$data.submenu item=sub}
                                            	<li><a href="{$sub[1]}">{$sub[0]}</a></li>
                                            {/foreach}
                                        </ul>
                                    </li> 
                                {else}
                                	<li><a href="{$data.url}" class="active--">{$data.name}</a></li>
                                {/if}
                            	
                            {/foreach}
							</ul>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="search_box pull-right">
                        <form id="frmsearch" action="{$baseurl}/search" method="get">
							<input type="text" placeholder="Search" name="search" id="search"/>
                        </form>    
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-bottom-->
	</header><!--/header-->
