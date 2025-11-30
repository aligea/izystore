function disableForm(form) {
	var btnsave = form.find("[type=submit]");
	form.attr('onsubmit', 'return false;');
	btnsave.hide();
	$('#izyloader').show();
}

function enableForm(form){
	var btnsave = form.find("[type=submit]");
	form.removeAttr('onsubmit', 'disabled');
	$('#izyloader').hide();
	btnsave.show();
}
