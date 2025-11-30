<!DOCTYPE html>
<html lang="en">
<head>
{include file = "templates/{$path_user}/common/header.tpl"}
</head>
<!--/head-->

<body>
{include file = "templates/{$path_user}/common/top-body.tpl"}
<div class="container animated bounceInDown" id="cart_items">

	<h2 class="title text-center">Shopping Cart / Keranjang Belanja</h2>
  
  <a href="{$baseurlroot}/product-list" class="btn btn-default"> <i class="fa fa-shopping-cart"></i> Continue shopping</a>
  <a href="{$baseurl}/customer/checkout.html" class="btn btn-default"> <i class="fa fa-crosshairs"></i> Next Step</a>
  
    <div class="table-responsive">
      <table class="table table-condensed table-bordered table-striped table-hover" id="table-cart">
        <thead>
          <tr class="">
          	<th>&nbsp;</th>
            <th>Item</th>
            <th>Opsi</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><button class="btn btn-danger btn-xs" type="button" title="Hapus item ini"><i class="fa fa-times"></i></button></td>
            <td>Autopot Inline Filter 16mm</td>
            <td><!--<a href="#"> Warna : Biru, Ukuran : XL</a> <a href="#" class="btn btn-xs btn-link"><i class="fa fa-pencil" title="Ubah opsi item"></i></a> -->
            	~
            </td>
            <td style="text-align:right;">2,250,000</td>
            <td>
            	<select class="form-control" id="" name="">
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                </select>
            </td>
            <td style="text-align:right;">2,250,000</td>
          </tr>
          <tr>
            <td><button class="btn btn-danger btn-xs" type="button" title="Hapus item ini"><i class="fa fa-times"></i></button></td>
            <td><a href="{$baseurl}/product/{$alias}.html">Autopot Inline Filter 16mm</a> <span class="cart-disc">(Disc. 20%)</span></td>
            <td><!--<a href="#"> Warna : Biru, Ukuran : XL</a> <a href="#" class="btn btn-xs btn-link"><i class="fa fa-pencil" title="Ubah opsi item"></i></a> -->
            	~
            </td>
            <td style="text-align:right;">2,250,000</td>
            <td>
            	<select class="form-control" id="" name="">
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                </select>
            </td>
            <td style="text-align:right;">2,250,000</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td style="text-align:right;" colspan="5">Subtotal : </td>
            <td style="text-align:right;">4,000,000</td>
          </tr>
          <tr>
            <td style="text-align:right;" colspan="5">Total berat (Kg.) : </td>
            <td style="text-align:right;">4,000,000</td>
          </tr>
        
        </tfoot>
      </table>
    </div>
</div>
{include file = "templates/$path_user/common/bottom-body.tpl"}
</body>
</html>