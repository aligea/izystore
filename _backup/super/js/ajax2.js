   // Mencatat status ketika tanggapan diterima
   
   var posisi_status_selesai = new Array(
          1,1,1,1,1,1,1,1,1,1,1,1,1,1,1);
   
   // Definisi fungsi
   function buatObjekXmlHttp()
   {
      var obj = null;
      if (window.ActiveXObject)
         obj = new ActiveXObject("Microsoft.XMLHTTP");   
      else 
         if (window.XMLHttpRequest)
            obj = new XMLHttpRequest();
          
      // Cek isi xmlHttp
      if (obj == null)
         document.write(
            "Browser tidak mendukung XMLHttpRequest");      
      return obj;    
   }
       
   function prosesData(objek_xml, url, var_nilai, 
                       id_elemen,indeks_posisi_status)
   { 
      if (objek_xml != null)
      {
         var obj = document.getElementById(id_elemen);
         objek_xml.open("POST", url);
         var contentType = "application/x-www-form-urlencoded";
         objek_xml.setRequestHeader("Content-Type", contentType);
         posisi_status_selesai[indeks_posisi_status]=0;
         
         objek_xml.onreadystatechange = function ()
         {
            if (objek_xml.readyState == 4)
			{
				if(objek_xml.status == 200)
	            {
    	           obj.innerHTML = objek_xml.responseText;
        	       posisi_status_selesai[indeks_posisi_status]=1;
            	}
			}
         }  
         objek_xml.send(var_nilai);
      }

   }
