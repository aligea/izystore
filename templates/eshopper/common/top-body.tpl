<div class="overlay-loader" id="loader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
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
              {if $setting.facebook != ""}<li><a href="{$setting.facebook}"><i class="fa fa-facebook"></i></a></li>{/if}
              {if $setting.twitter != ""}<li><a href="{$setting.twitter}"><i class="fa fa-twitter"></i></a></li>{/if}
              {if $allsetting.instagram != ""}<li><a href="{$allsettings.instagram}"><i class="fa fa-instagram"></i></a></li>{/if}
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
      {$runningtext}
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
              {foreach from=$topnav item=nav}
                {if isset($nav.child)}
                  <li>
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">{$nav.name} <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                      {foreach from=$nav.child item=child}
                        <li class="none"><a href="{$baseurl}/{$child.url}">{$child.name}</a></li>
                      {/foreach}
                      </ul>
                  </li>
                {else}
                  <li><a class="" href="{$baseurl}/{$nav.url}">{$nav.name}</a></li>
                {/if}
              {/foreach}
            </ul>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="search_box pull-right">
            <form id="frmsearch" action="{$baseurl}/search" method="get" class="">
              <input type="text" placeholder="Search" name="q" id="q" value="{$searchq}"/> <br>
              <input type="hidden" name="order" value="{$smarty.get['order']}">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/header-bottom--> 
</header>
<!--/header-->