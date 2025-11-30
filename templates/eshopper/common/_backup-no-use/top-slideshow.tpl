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
                        {foreach from=$allbanner.atas key=myId item=itemBanner}
							<div class="item {if $index==0} active {/if}" style="padding-left:0;" align="center">
                        
                                	<img class="img-responsive" src="{$itemBanner.imgbanner}" alt="{$itemBanner.title}" height="250" />
           						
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
	</section><!--/slider-->
