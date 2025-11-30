var jqxhr = null;
var baseurl = decodeURIComponent(getCookie('baseurl'));
var baseurlroot = decodeURIComponent(getCookie('baseurlroot'));


function updateItemCart(id,qty,counter){
	$.ajax({
    type : 'POST',
	url : baseurl + '/cart/update',
	data : {
		'id' : id,
		'qty' : qty
	},
	beforeSend : function(){
	  $('#loader').show();
	},
	complete : function(){
	  $('#loader').hide();
	},
	error : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		$('#jlhbarang').removeClass('animated bounceInUp', function(){});
		$('#jlhbarang').addClass('animated bounceInUp');
		$('#jlhbarang').html(result.headcart.jumlah_item);
		$('#headcart_subtotal').html(result.headcart.subtotal);
		$('#headcart_jumlah_item').html(result.headcart.jumlah_item);
		$('#headcart_totalberat_cart').html(result.headcart.totalberat_cart);
		$('#detailcart_totalharga_item').html(result.detailcart[counter].totalharga_item);
		// console.log(result.detailcart[0].alias);
		
		toastr["success"]("Anda memiliki " + result.headcart.jumlah_item + " item di keranjang anda. Cek keranjang belanja / cart anda di sebelah kanan atas.");
	}
  });	
}

function addItemToCart(id){
  $.ajax({
    type : 'POST',
	url : baseurl + '/cart/add',
	data : {
		'id' : id,
		'nama_atribut' : $('#nama_attribut').val(),
		'nama_atribut2' : $('#nama_attribut2').val(),
		'value_atribut' : $('#dd_attribut').val(),
		'value_atribut2' : $('#dd_attribut2').val(),
	},
	beforeSend : function(){
	  $('#loader').show();
	},
	complete : function(){
	  $('#loader').hide();
	},
	error : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		$('.cart-jumlah_item').html(result.headcart.jumlah_item);
		$('.cart-subtotal').html(result.headcart.subtotal);
		
		toastr["success"]("Anda memiliki " + result.headcart.jumlah_item + " item di keranjang anda. Cek keranjang belanja / cart anda di sebelah kanan atas.");
	}
  });	
}

function deleteCart(product_id){
  var konfirm = confirm('Yakin hapus data ini ?');
  if(!konfirm){
    return;
  }
  $.ajax({
    type : 'POST',
	url : baseurl + '/cart/delete',
	data : {
		'product_id' : product_id,
	},
	beforeSend : function(){
	  $('#loader').show();
	},
	complete : function(){
	  $('#loader').hide();
	},
	error : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		$('#jlhbarang').removeClass('animated bounceInUp', function(){});
		$('#jlhbarang').addClass('animated bounceInUp');
		$('#jlhbarang').html(result.headcart.jumlah_item);
		if(result.status == 'berhasil'){
			$('#row_cart_'+product_id).remove();
			$('#headcart_subtotal').html(result.headcart.subtotal);
			$('#headcart_jumlah_item').html(result.headcart.jumlah_item);
			$('#headcart_totalberat_cart').html(result.headcart.totalberat_cart);
			toastr["success"]("Item keranjang anda berhasil dihapus.");
		}else{
			toastr["error"](result.status);
		}
	}
  });	
}





//-- skrip ini gak di pakai lagi, tapi buat referensi aja. nnt setelah ok, di hapus aja lah.
function hapusBarang(id) {
	jConfirm("Anda Yaking mau hapus", "Perhatian", function(r) {
		if (r) {
			var disc = $('#discount').attr('value');
			var that = $("#sidecarthapus_" + id).busy({
				img : 'images/zoomloader.gif'
			});
			$.ajax({
				type : "POST",
				url : "query/delBarang.php",
				data : "productID=" + id + "&disc=" + disc,
				dataType : "json",
				success : function(r) {
					$("#jlhbarang").text(r.jlh);
					$("#jlhbarang2").html(r.jlh);
					$("#sidecartsubtotal").text("Rp." + addCommas(r.totalcarts));
					$("#sidecarttotal").text("Rp." + addCommas(r.totalbayar));
					$("#disc").text(addCommas(r.totaldisc));
					that.busy("hide");
					$("#tablecart").find("#trsidecart_" + id).fadeOut(function() {
						$("#tablecart").find("#trsidecart_" + id).remove();
					});
				}
			})
		}
	});
}

function beliBarang(id) {
	$.ajaxSetup({
		cache : false
	});

	var that = $("#but_buy" + id).busy();
	$.ajax({
		type : "POST",
		url : "query/beliBarang.php?i=" + new Date().getTime(),
		dataType : "json",
		cache : false,
		data : "productID=" + id,
		success : function(r) {
			$("#jlhbarang").text(r.jlh);
			$("#jlhbarang2").html(r.jlh);
			if (r.jlh == 0) {
				$(".topcart").hide();
			}
			showNoty("<div style='font-size:10pt;'>anda memiliki " + r.jlh + " item di keranjang anda</div><div style='font-size:7pt;'>Cek keranjang belanja anda di sebelah kiri atas</div>");
			that.busy("hide");
		}
	});
	return false;
}

function updateBarang(id) {
	var qty = $("#sidecartqty_" + id).attr("value");
	var disc = $('#discount').attr('value');
	var that = $("#sidecartupdate_" + id).busy();
	$.ajax({
		type : "POST",
		url : "query/updateBarang.php?i=" + new Date().getTime(),
		dataType : "json",
		cache : false,
		data : "productID=" + id + "&qty=" + qty + "&disc=" + disc,
		success : function(r) {
			$("#jlhbarang").text(r.jlh);
			$("#jlhbarang2").html(r.jlh);
			//  setTimeout(	function() { that.busy("hide"); }, 2000);
			$("#tablecart").find("#sidecartberat_" + id).text(r.berat);
			if (r.status == "1") {
				$("#tablecart").find("#sidecartsubttotal_" + id).text("Rp." + addCommas(r.subtotal));
				$("#tablecart").find("#sidecartberat_" + id).text(r.berat);
				$("#tablecart").find("#sidecartberat").text(addCommas(r.totalberat));
				$("#tablecart").find("#sidecartsubtotal").text("Rp." + addCommas(r.totalcarts));
				$("#tablecart").find("#sidecarttotal").text("Rp." + addCommas(r.totalbayar));
				$("#disc").text(addCommas(r.totaldisc));

			}
			that.busy("hide");
		}
	});
}

function addCommas(nStr) {
	nStr += '';
	x = nStr.split('.');
	x1 = x[0];
	x2 = x.length > 1 ? '.' + x[1] : '';
	var rgx = /(\d+)(\d{3})/;
	while (rgx.test(x1)) {
		x1 = x1.replace(rgx, '$1' + ',' + '$2');
	}
	return x1 + x2 + ',-';
}

function isInteger(s) {
	return (s.toString().search(/^-?[0-9]+$/) == 0);
}

function addToCompare(id) {
	if (jqxhr != null) {
		jqxhr.abort();
	}

	jqxhr = $.post('query/add-to-compare.php', {
		'product_id' : id
	}, function(data) {
		checkCompare();
	});
}

function checkCompare() {
	//$('#compare-leash').slideDown('fast');
	jqxhr = $.getJSON('query/check-compare.php', function(data) {
		if (parseInt(data.total) > 0) {
			$('#totalCompare').html(data.total);
			$('#compare-leash').fadeIn('fast');
		} else {
			$('#compare-leash').hide();
		}

	})
}

function loadCarts() {
	$.ajaxSetup({
		cache : false
	});
	$('#ajax-loader').fadeIn();
	var loader = $('#pesanan').busy();
	$.ajax({
		url : 'query/data-carts.php',
		success : function(b) {
			var json = JSON.parse(b);
			$("#ordered-products").html("");

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var modul = "hapusBarang(" + item.id + "); return false";
					var li1 = "<li>";
					var li2 = "</li>";
					var jlh = "(" + item.jlhProduk + ") ";
					var harga = "<span class='hargacart'>x Rp. " + item.harga + "</span>";

					$("#ordered-products").append("<li>" + item.judul + "<br />" + jlh + harga + "</li>");
				});
			}
			var totalcarts = "Rp. " + json.datasettings.totalcarts;
			$(".harga_subtotal").html(totalcarts);
			$('#ajax-loader').fadeOut();
			loader.busy("hide");
		}
	});
}

function resetCart() {
	var konfirm = confirm('Are you sure to reset your cart ?');
	if (konfirm) {
		$.post('query/reset-cart.php', {
			time : new Date().getTime()
		}, function(data) {
			//window.location.reload();
			var result = $.trim(data);
			if (result == 'berhasil') {
				window.location.reload();
			}
		});
	}
}

function resetCompare() {
	$.get('query/reset-compare.php', function() {
		checkCompare();
	});
}
