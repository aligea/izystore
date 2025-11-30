<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
 <script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>

<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'comment' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('comment');
    oEditor.SetHTML("");
}
</script>
<script type="text/javascript" >
$(document).ready(function() {
		$('.inputDate').DatePicker({
			format:'d-m-Y',
			date: $('#inputDate').val(),
			current: $('#inputDate').val(),
			starts: 1,
			position: 'right',
			onBeforeShow: function(){
				$('#inputDate').DatePickerSetDate($('#inputDate').val(), true);
			},
			onChange: function(formated, dates){
				$('#inputDate').val(formated);
				if ($('#closeOnSelect input').attr('checked')) {
					$('#inputDate').DatePickerHide();
				}
			}
		});




jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
  var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/

  //check to see if in correct format

  if(!objRegExp.test(strValue))

    return false; //doesn't match pattern, bad date

  else{

    var strSeparator = strValue.substring(2,3) 

    var arrayDate = strValue.split(strSeparator); 

    //create a lookup for months not equal to Feb.

	if(arrayDate[1]>12){

		return false

	}



	if(arrayDate[0]>32){

		return false

	}

	return true;

  }  

  return false; //any other values, bad date

});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var idnews	    		= <?php echo $_GET['idnews']; ?>;
	var inputDate	    	= $('#inputDate').attr('value');
	var nama	    		= $('#nama').attr('value');
	var email	    		= $('#email').attr('value');
	var website	    		= $('#website').attr('value');
	var status	    		= $('#status').attr('value');
	var oFCKeditor 			= FCKeditorAPI.GetInstance('comment');
	var comment	 			= oFCKeditor.GetData();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/insertComment.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "idnews="+ idnews+"& inputDate="+inputDate+"& nama="+encodeURIComponent(nama)+"& email="+email+"& website="+encodeURIComponent(website)+"& status="+status+"& comment="+encodeURIComponent(comment),
				success: function(r){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					$(':password, :file', '#simpan').val('');  
					$('#email, #nama, #website,').val('');
					ClearContent();
					that.busy("hide")
				}
			});
		}
		});
	return false;
}
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
		   idnews: {
                required: true,
                rangelength: [2, 120]
            },
			inputDate: {
                required: true,
                validateDate: true
			},
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            email: {
                required: true,
				email: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
                rangelength: [1, 2]
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            email: {
                required: "Perlu diisi"
            }, 
			inputDate: {
               	required: "Perlu diisi",
                validateDate: "Masukkan Format date yang benar dd-mm-yyyy"
            },
            status: {
                required: "Perlu diisi",
                rangelength: "Perlu diisi",
			},
		}
});
});


function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>

<?php
$csql="select * from tb_content where id='".$_GET['idnews']."'";
$qry=mysql_query($csql);
$row=mysql_fetch_array($qry);

$judul=$row['name'];


?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Data Comment</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcomment&idnews=<?php echo $_GET['idnews'];?>&path=<?php echo $_GET['path']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
        
        <p>
    	<label>
        News Title<br />
        </label>
        <h5><?php echo $judul; ?></h5>
		</p>

        <p>
    	<label>
        Tanggal
        <br />
        </label>
        <input class="inputDate" type="text" name="inputDate" id="inputDate" value="<?php echo date("d-m-Y"); ?>"  style="width:100px;"/> 
		</p>
        
        <p>
    	<label>
        Nama<br />
        </label>
        <input class="text" type="text" name="nama" id="nama" /> 
		</p>
        
        <p>
    	<label>
        Email<br />
        </label>
        <input class="text" type="text" name="email" id="email" /> 
		</p>
        
        <p>
    	<label>
        Website
        </label>
        <input class="text" type="text" name="website" id="website" /> 
		</p>
        
        <p>
    	<label>
       	Status
        </label><br />
		<select name="status" id="status" class="status">
    	  <option value="aktif" selected="selected" >Aktif</option>
    	  <option value="tidak aktif" >Tidak Aktif</option>
  	    </select>    
		</p>
        
</fieldset>
        <p>
        <label></label>
    	<textarea name="comment" cols="50" rows="4" id="comment"></textarea>  
        </p>

</form>
</div>
<div class="clear"></div>
