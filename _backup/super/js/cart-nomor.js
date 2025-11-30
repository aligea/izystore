$(document).ready(function(){ 
	



	$(".productPriceWrapRight a img").click(function() {
		var productIDValSplitter 	= (this.id).split("_");
		var productIDVal 			= productIDValSplitter[1];

			$("#notificationsLoader").html('<img src="images/loader.gif">');
			$.ajax({  
			type: "POST",  
			url: "class/inc/functions.php",  
			data: { productID: productIDVal, action: "addToBasket"},  
			success: function(theResponse) {
					$('#mycart').before("<span id='mycart'>"+theResponse+"</span>").remove();
			}  
			}); 

				
	});
	
	

});
