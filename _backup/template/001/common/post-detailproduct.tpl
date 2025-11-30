<div class="product-details">
  <!--product-details-->
  <div class="col-sm-5">
    <div class="view-product"> 
    	<img src="{$detproduct.images}" alt="{$detproduct.judul}" />
    </div>
    
  </div>
  <div class="col-sm-7">
    <div class="product-information">
      <!--/product-information-->
      <h2>{$detproduct.judul}</h2>
      <span> 
            {if $detproduct.spesial > 0}
            <div class="price">
            <span style="text-decoration:line-through;">Rp {$detproduct.price} </span>
            <strong class="color1">Rp {$detproduct.spesial}</strong> &nbsp; <span class="hargaspesial color4"><strong>(Special Price)</strong></span>
            </div>
            {else}
            <span class="price">Rp {$detproduct.price} </span>
            {/if}
        
        <button type="button" class="btn btn-fefault cart" onclick="beliBarang({$detproduct.id})"> <i class="fa fa-shopping-cart"></i> Add to cart </button>
      </span>
      
      <p>
      {$detproduct.keterangan}
      </p>
      
      
    </div>
    <!--/product-information-->
  </div>
</div>
<!--/product-details-->
