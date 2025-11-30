					<div class="features_items"><!--features_items-->
						<h2 class="title text-center">Result Search {if $jlhcari >0 } {$jlhcari} found  {else} Not Found {/if}</h2>
                        <div class="row">
                        {foreach from=$productsearch key=myId item=data}
                            <div class="col-sm-4">
                                <div class="product-image-wrapper">
                                    <div class="single-products">
                                            <div class="productinfo text-center">
                                                <a href="detailproduct.php?id={$data.id}" title="Click to see detail"><img src="{$data.images}" alt="{$data.simple}" /></a>
                                                <h2>Rp. {$data.price}</h2>
                                                <p>{$data.judul}</p>
                                                <a onclick="beliBarang({$data.id}); return false;" href="javascript:void(0)" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                            </div>
                                            <!--
                                            <div class="product-overlay">
                                                <div class="overlay-content">
                                                    <h2>{$data.price}</h2>
                                                    <p>{$data.judul}</p>
                                                    <a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                                                </div>
                                            </div>
                                    		-->
                                    </div>
                                    
                                </div>
                            </div>
                        {/foreach}
                        </div>
						<div class="row">
                    	{include file = "template/{$path_user}/common/pagination.tpl"}
                        </div>
                    </div><!--features_items-->
