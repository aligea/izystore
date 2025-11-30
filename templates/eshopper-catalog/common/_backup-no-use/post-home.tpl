					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Features Items</h2>
                        
                        {$kolom = 1}
                        {foreach from=$feature key=myId item=data}                           
                            <div class="col-xs-6 col-sm-4 col-md-4">
                                <div class="product-image-wrapper">
                                    <div class="single-products">
                                            <div class="productinfo text-center">
                                                <a href="detailproduct.php?id={$data.id}" title="Click to see detail">
                                                	<img src="{$data.gambar}" alt="{$data.simple}" class="img-responsive img-thumbnail" />
                                                </a>    
                                                <h2>Rp. {$data.harga}</h2>
                                                <p>{$data.nama}</p>
                                                <a href="javascript:void(0)" onclick="beliBarang({$data.id})"  class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                            </div>
                                    </div>  
                                </div>
                            </div>
                            
                        {/foreach}
					</div><!--features_items-->
					
					<div class="recommended_items"><!--recommended_items-->
						<h2 class="title text-center">Best Seller items</h2>
                            {foreach from=$terlaris item=data}
									<div class="col-xs-6 col-sm-4 col-md-4">
										<div class="product-image-wrapper">
											<div class="single-products">
												<div class="productinfo text-center">
                                                <a href="detailproduct.php?id={$data.id}" title="Click to see detail">
                                                	<img src="{$data.gambar}" alt="{$data.simple}" class="img-responsive img-thumbnail" />
                                                </a>    
													<h2>Rp. {$data.harga}</h2>
													<p>{$data.nama}</p>
													<a href="javascript:void(0)" onclick="beliBarang({$data.id})" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
												</div>
												
											</div>
										</div>
									</div>
                            {/foreach}
                            
					</div><!--/recommended_items-->
					
