					<div class="left-sidebar">
						<h2>Category</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
						{foreach from=$categories key=myId item=datasidecat}
                        	{if $datasidecat.jlhcat > 0}
                            <div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title">
										<a data-toggle="collapse" data-parent="#accordian" href="#cat-{$datasidecat.id}">
											<span class="badge pull-right"><i class="fa fa-plus"></i></span>
											{$datasidecat.judul}
										</a>
									</h4>
								</div>
								<div id="cat-{$datasidecat.id}" class="panel-collapse collapse">
									<div class="panel-body">
										<ul>
                                        {foreach from=$datasidecat.arrcat key=myId item=subcat}
											<li><a href="{$subcat[1]}">{$subcat[0]}</a></li>
                                        {/foreach}
										</ul>
									</div>
								</div>
							</div>
                            {else}
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4 class="panel-title"><a href="product-list.php?cat={$datasidecat.id}">{$datasidecat.judul}</a></h4>
								</div>
							</div>
                            {/if}
                        {/foreach}	
                            
						</div><!--/category-products-->
					
						
						<div class="shipping text-center"><!--shipping-->
							<img src="images/banner-1.jpg" alt="" />
						</div><!--/shipping-->
					
					</div>
