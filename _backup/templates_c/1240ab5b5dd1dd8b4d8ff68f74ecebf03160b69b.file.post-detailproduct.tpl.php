<?php /* Smarty version Smarty-3.0.8, created on 2015-03-03 10:08:47
         compiled from "template/001/common/post-detailproduct.tpl" */ ?>
<?php /*%%SmartyHeaderCode:156925924954f525bfb82880-36103091%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1240ab5b5dd1dd8b4d8ff68f74ecebf03160b69b' => 
    array (
      0 => 'template/001/common/post-detailproduct.tpl',
      1 => 1425351802,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '156925924954f525bfb82880-36103091',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="product-details">
  <!--product-details-->
  <div class="col-sm-5">
    <div class="view-product"> 
    	<img src="<?php echo $_smarty_tpl->getVariable('detproduct')->value['images'];?>
" alt="<?php echo $_smarty_tpl->getVariable('detproduct')->value['judul'];?>
" />
    </div>
    
  </div>
  <div class="col-sm-7">
    <div class="product-information">
      <!--/product-information-->
      <h2><?php echo $_smarty_tpl->getVariable('detproduct')->value['judul'];?>
</h2>
      <span> 
            <?php if ($_smarty_tpl->getVariable('detproduct')->value['spesial']>0){?>
            <div class="price">
            <span style="text-decoration:line-through;">Rp <?php echo $_smarty_tpl->getVariable('detproduct')->value['price'];?>
 </span>
            <strong class="color1">Rp <?php echo $_smarty_tpl->getVariable('detproduct')->value['spesial'];?>
</strong> &nbsp; <span class="hargaspesial color4"><strong>(Special Price)</strong></span>
            </div>
            <?php }else{ ?>
            <span class="price">Rp <?php echo $_smarty_tpl->getVariable('detproduct')->value['price'];?>
 </span>
            <?php }?>
        
        <button type="button" class="btn btn-fefault cart" onclick="beliBarang(<?php echo $_smarty_tpl->getVariable('detproduct')->value['id'];?>
)"> <i class="fa fa-shopping-cart"></i> Add to cart </button>
      </span>
      
      <p>
      <?php echo $_smarty_tpl->getVariable('detproduct')->value['keterangan'];?>

      </p>
      
      
    </div>
    <!--/product-information-->
  </div>
</div>
<!--/product-details-->
