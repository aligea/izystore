<?php
//-- revisi 02-01-2014 (ali)
function create_voucher($l = 10) {
	$c = "ABCDEFHIJKLMNOPQRSTUVWXYZ0123456789";
	for (; $l > 0; $l--) {
		$s .= $c{rand(0, strlen($c))};
	}
	return str_shuffle($s);
}

function random_string($l = 10) {
	$c = "ABCDEFHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
	for (; $l > 0; $l--) {
		$s .= $c{rand(0, strlen($c))};
	}
	return str_shuffle($s);
}

function backup_tables($name, $tables = '*') {
	//get all of the tables
	if ($tables == '*') {
		$tables = array();
		$result = mysql_query('SHOW TABLES');
		while ($row = mysql_fetch_row($result)) {
			$tables[] = $row[0];
		}
	} else {
		$tables = is_array($tables) ? $tables : explode(',', $tables);
	}

	//cycle through
	foreach ($tables as $table) {
		$result = mysql_query('SELECT * FROM ' . $table);
		$num_fields = mysql_num_fields($result);

		$return .= 'DROP TABLE IF EXISTS ' . $table . ';';
		$row2 = mysql_fetch_row(mysql_query('SHOW CREATE TABLE ' . $table));
		$return .= "\n\n" . $row2[1] . ";\n\n";

		for ($i = 0; $i < $num_fields; $i++) {
			while ($row = mysql_fetch_row($result)) {
				$return .= 'INSERT INTO ' . $table . ' VALUES(';
				for ($j = 0; $j < $num_fields; $j++) {
					$row[$j] = addslashes($row[$j]);
					$row[$j] = ereg_replace("\n", "\\n", $row[$j]);
					if (isset($row[$j])) { $return .= '"' . $row[$j] . '"';
					} else { $return .= '""';
					}
					if ($j < ($num_fields - 1)) { $return .= ',';
					}
				}
				$return .= ");\n";
			}
		}
		$return .= "\n\n\n";
	}

	//save file
	$handle = fopen('db-backup-' . time() . '-' . (md5(implode(',', $tables))) . '.sql', 'w+');
	fwrite($handle, $return);
}

function maintenance() {
	$sqlsetting = "select * from tb_setting where id='1'";
	$qrysetting = mysql_query($sqlsetting);
	$rowsetting = mysql_fetch_array($qrysetting);

	mysql_free_result($qrysetting);

	if ($rowsetting['maintenance'] == "1") {
		redirect("under.php");
	}
	return $rowsetting;
}

function viewtestimoni() {
	$testi = '
        <fieldset class="box boxstyle1 bgputih p-bottom15">								 <!--TESTIMONIAL -->
        <legend class="legendnomor" align="center">TESTIMONI</legend>
        <form id="form1" method="post" action="" class="form_style">
        <div class="grid_6 alpha">
        <p>
        <label>Nama</label>
        <input type="text" name="search" id="search" />
        </p>
        
        <p>
        <label>Email</label>
        <input type="text" name="search" id="search" />
        </p>
        
        <p>
        <label>Pesan</label>
        <textarea name="testi" id="testi" cols="45" rows="5"></textarea>
        </p>
        
        <p>
        <input name="buttesti" type="button" value="Submit" style="cursor:pointer;" />
        </p>
        
        </div>
        
        <div class="grid_6">
        <p>
        <label>&nbsp;</label>
        <textarea name="testi" id="testi" cols="45" rows="12" style="height:214px;"></textarea>		 <!-- TEMPAT TAMPIL TESTIMONIAL YG SUDAH DI INPUT -->
        </p>
        </div>
        
        </form>        
        </fieldset>
        ';
	echo $testi;
}

function viewtopnav() {
	echo '<ul class="nobullet">
<li><a href="index.php"><img src="images/top_home.png" /></a></li>';

	$csql = "select * from tb_menu_top where status='1' ORDER BY urut ASC";
	$cqry = mysql_query($csql);
	while ($crow = mysql_fetch_array($cqry)) {
		if ($crow['page'] != "") {
			echo '<li><a href="?mod=page&content=' . $crow['page'] . '">' . $crow['name'] . '</a></li>';
		} else {
			echo '<li><a href="' . $crow['url'] . '">' . $crow['name'] . '</a></li>';
		}
	}
	echo '</ul>';
}

function viewhasilcari($sql, $jumlahdata, $statushal, $url) {
	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = $jumlahdata;
	$Paging -> LinksPerPage = 6;
	$Paging -> PageVarName = "page";
	$url_tambahan = $url;

	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}

	$namamodule = "Hasil Pencarian";
	$sqlproduk_limit = sprintf("%s LIMIT %d, %d", $sql, $endoffset, $Paging -> ResultsPerPage);

	$qryproduk = mysql_query($sqlproduk_limit) or die(mysql_error());
	$jlhdata = mysql_num_rows($qryproduk);
	$Paging -> TotalResults = mysql_num_rows(mysql_query($sql));
	$InfoArray = $Paging -> InfoArray();

	$jumlahnomor = mysql_num_rows(mysql_query($sql));
	//			if($jlhdata>0){
	echo '<h3 class="legendnomor" style="font-size:18px;">Hasil Pencarian </h3>';
	echo '
<div class="grid_16 alpha omega nomargin pagination_bar" style="padding-left:20px; margin-bottom:20px;">';
	echo "<ul class='number'>";
	echo "<li><strong>Page : </strong></li>";
	/* Print our first link */
	if ($InfoArray["CURRENT_PAGE"] != 1) {
		echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
	} else {
	}//
	/* Print out our prev link */
	if ($InfoArray["PREV_PAGE"]) {
		echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
	} else {
	}

	/* Example of how to print our number links! */
	for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
		if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
			echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
		} else {
			echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
		}
	}
	/* Print out our next link */
	if ($InfoArray["NEXT_PAGE"]) {
		echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
	}

	/* Print our last link */
	if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
		echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";
	}

	echo "</ul>";
	echo "</div>";

	echo '<div class="clear"></div>';
	echo "<h4 style='font-style:italic; margin-left:10px; margin-top:20px;'>Ditemukan " . $jumlahnomor . " nomor dari hasil pencarian</h4>";
	// <!-- Begin untuk Page Numbering -->
	if ($statushal == "1") {

		echo '<div class="grid_1 alpha" align="center"><h5>Page</h5></div>
<div class="grid_11 omega">';
		echo "<ul class='number'>";
		/* Print our first link */
		if ($InfoArray["CURRENT_PAGE"] != 1) {
			echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
		} else {
		}
		/* Print out our prev link */
		if ($InfoArray["PREV_PAGE"]) {
			echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
		} else {
		}

		/* Example of how to print our number links! */
		for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
			if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
				echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			} else {
				echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			}
		}
		/* Print out our next link */
		if ($InfoArray["NEXT_PAGE"]) {
			echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
		}

		/* Print our last link */
		if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
			echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";
		}

		echo "</ul>";
		echo "</div>";

		echo '<div class="clear"></div>';
	}
	// <!-- End untuk Page Numbering -->

	// <!-- Begin Listing nomor -->

	echo '<ul class="nobullet">';
	$datake = 1;
	while ($rowproduk = mysql_fetch_array($qryproduk)) {
		if ($rowproduk['harga'] == 0) { $harga_nomor = " CALL";
		} else {$harga_nomor = rupiah($rowproduk['harga']);
		}
		if ($rowproduk['pulsa'] + $rowproduk['tambah_pulsa'] == 0) { $jumlahPulsa = " NO DATA";
		} else {$jumlahPulsa = rupiah($rowproduk['pulsa'] + $rowproduk['tambah_pulsa']);
		}
		$kata = "
<div style='line-height:20px; font-size:14px; text-align:left; padding:10px;'>
Nomor : <span style='color:yellow'>" . $rowproduk['nomor1'] . "</span><br>
Harga : <span style='color:yellow'>Rp. " . $harga_nomor . "</span><br>
Jumlah Pulsa : <span style='color:yellow'>Rp." . $jumlahPulsa . "</span><br>

<span style='color:#666'>" . strtoupper($rowproduk['nama']) . "</span><br>
<span style='color:#ccc'>" . $rowproduk['alamat'] . "</span><br>
<span style='color:#666'>" . $rowproduk['telp'] . "</span><br>
</div>
";
		if ($datake < 4 AND $_GET['page'] < 2) {
			echo '<li class="bgnomor2" style="background-image:url(images/big_' . $rowproduk['img_nomor'] . ')"><a rel="tooltip" title="' . $kata . '" href="?mod=detail&nomor=' . $rowproduk['nomor1'] . '">' . $rowproduk['nomor1'] . '</a></li>';
		} else {
			if ($rowproduk['lokasi'] == "S") {
				$gambarlokasi = "2";
			} else {
				$gambarlokasi = "";
			}
			echo '<li class="bgnomor" style="background-image:url(images/' . $gambarlokasi . $rowproduk['img_nomor'] . ')"><a rel="tooltip" title="' . $kata . '" href="?mod=detail&nomor=' . $rowproduk['nomor1'] . '">' . $rowproduk['nomor1'] . '</a></li>';
		}
		$datake++;
	}
	echo '</ul>';

	echo "<div class='clear'></div>";
	// <!-- End Listing nomor -->

	// <!-- Begin untuk Page Numbering -->

	echo '
<div class="grid_16 omega" style="margin-top:20px; margin-bottom:20px;">';
	echo "<ul class='number'>";
	/* Print our first link */
	echo "<li><strong>Page</strong></li>";
	if ($InfoArray["CURRENT_PAGE"] != 1) {
		echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
	} else {
	}
	/* Print out our prev link */
	if ($InfoArray["PREV_PAGE"]) {
		echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
	} else {
	}

	/* Example of how to print our number links! */
	for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
		if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
			echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
		} else {
			echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
		}
	}
	/* Print out our next link */
	if ($InfoArray["NEXT_PAGE"]) {
		echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
	}

	/* Print our last link */
	if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
		echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";
	}

	echo "</ul>";
	echo "</div>";

	echo '<div class="clear"></div>';
	// <!-- End untuk Page Numbering -->

	//			}
}

function view_side_operator() {
	echo '<h3 class="heading nomargin">OPERATOR</h3>';
	echo '<div class="box boxstyle2">';
	echo '<ul class="m-left30 m-right30">';
	$sqloperator = "select * from tb_kartu WHERE status='1' order by urut ASC";
	$qryoperator = mysql_query($sqloperator);
	while ($rowoperator = mysql_fetch_array($qryoperator)) {
		$sqltotalop = "select * from tb_nomorcantik where kartu='" . strtolower($rowoperator['kartu']) . "'";
		$qrytotalop = mysql_query($sqltotalop);
		$jlhop = mysql_num_rows($qrytotalop);
		echo '<li class="nomargin"><a href="?kategori=umum&mod=listnomor&kartu=' . $rowoperator['kartu'] . '">' . $rowoperator['kartu'] . '</a> <span class="abu">( ' . $jlhop . ' ) </span></li>';
	}
	echo "</ul></div>";
}

function view_side_categories() {
	echo '<h3 class="heading nomargin">CATEGORIES</h3>';
	echo '<div class="box boxstyle2 ">';
	echo '<ul class="m-left30 m-right30">';

	$query_recmodule_index = "select * from tb_module_kartu where ngmodule_aktif='1' order by kategori ASC, urut ASC";
	$recmodule_index = mysql_query($query_recmodule_index);
	//$totalRows_recmodule_index = mysql_num_rows($recmodule_index);

	while ($row_recmodule_index = mysql_fetch_array($recmodule_index)) {
		$hitung_jlh_rec = $row_recmodule_index['ngmodule_masterphp'];
		$qry_hitung_jlh_rec = mysql_query($hitung_jlh_rec);

		if ($qry_hitung_jlh_rec) {
			$jlh_rec = mysql_num_rows($qry_hitung_jlh_rec);
		}

		if ($kategori != $row_recmodule_index['kategori']) {
			echo "<li class='nobullet' style='margin-left:-15px; margin-top:20px;'><h5 style='color:#a40404'>" . $row_recmodule_index['kategori'] . "</h5></li>";
			$kategori = $row_recmodule_index['kategori'];
		}
		if ($row_recmodule_index['ngmodule_name'] == $_GET['mod']) {
			echo "<li class='nomargin'><a href=?kategori=" . $row_recmodule_index['ngmodule_name'] . " class='adlink'>" . $row_recmodule_index['ngmodule_title'] . " <span class='abu'>(" . $jlh_rec . ") </span></a></li>";
		} else {
			echo "<li class='nomargin'><a href=?kategori=" . $row_recmodule_index['ngmodule_name'] . " class='adlink'>" . $row_recmodule_index['ngmodule_title'];
			if ($row_kategori['kategori'] <> 'UMUM') {
				echo " <span class='abu'>(" . $jlh_rec . ") </span> ";
			}
		}
		echo "</a></li>";
	}

	echo "</ul></div>";
}

function viewnomor($kartu, $mod, $jumlahdata, $statushal) {

	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = $jumlahdata;
	$Paging -> LinksPerPage = 6;
	$Paging -> PageVarName = "page";
	$url_tambahan = "&kategori=$mod&mod=listnomor&kartu=" . $kartu . "";

	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}

	$sqlmodule = "select * from tb_module_kartu where ngmodule_name='" . $mod . "'";
	$qrymodule = mysql_query($sqlmodule);
	$rowmodule = mysql_fetch_array($qrymodule);
	$module = $rowmodule['ngmodule_php'];
	$namamodule = $rowmodule['ngmodule_title'];
	$query_recnomor = str_replace('%1', $kartu, $module);
	$sqlproduk = $query_recnomor;
	$totalnomor = mysql_num_rows(mysql_query($sqlproduk));

	$sqlproduk_limit = sprintf("%s LIMIT %d, %d", $sqlproduk, $endoffset, $Paging -> ResultsPerPage);
	$qryproduk = mysql_query($sqlproduk_limit) or die(mysql_error());
	$jlhdata = mysql_num_rows($qryproduk);
	$Paging -> TotalResults = mysql_num_rows(mysql_query($sqlproduk));
	$InfoArray = $Paging -> InfoArray();

	if ($jlhdata > 0) {
		//echo '<fieldset class="box border_style2 bgputih p-bottom10 m-bottom40" align="center" style="padding-top:20px;">';
		echo '<h3 class="legendnomor" style="font-size:18px;"> Kartu ' . strtoupper($kartu) . " - " . $namamodule . ' ( ' . $totalnomor . ' ) </h3>';
		// <!-- Begin untuk Page Numbering -->
		if ($statushal == "1") {

			echo '
<div class="grid_16 alpha omega nomargin pagination_bar" style="padding-left:20px; margin-bottom:20px;">';
			echo "<ul class='number'>";
			echo "<li><strong>Page : </strong></li>";
			/* Print our first link */
			if ($InfoArray["CURRENT_PAGE"] != 1) {
				echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
			} else {
			}
			/* Print out our prev link */
			if ($InfoArray["PREV_PAGE"]) {
				echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
			} else {
			}

			/* Example of how to print our number links! */
			for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
				if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
					echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
				} else {
					echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
				}
			}
			/* Print out our next link */
			if ($InfoArray["NEXT_PAGE"]) {
				echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
			}

			/* Print our last link */
			if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
				echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";
			}

			echo "</ul>";
			echo "</div>";

			echo '<div class="clear"></div>';
		}
		// <!-- End untuk Page Numbering -->

		// <!-- Begin Listing nomor -->

		echo '<div style="margin-bottom:50px;"><ul class="nobullet">';
		$datake = 1;
		while ($rowproduk = mysql_fetch_array($qryproduk)) {
			if ($rowproduk['harga'] == 0) { $harga_nomor = " CALL";
			} else {$harga_nomor = rupiah($rowproduk['harga']);
			}
			if ($rowproduk['pulsa'] + $rowproduk['tambah_pulsa'] == 0) { $jumlahPulsa = " NO DATA";
			} else {$jumlahPulsa = rupiah($rowproduk['pulsa'] + $rowproduk['tambah_pulsa']);
			}
			$kata = "
<div style='line-height:20px; font-size:14px; text-align:left; padding:10px;'>
Nomor : <span style='color:yellow'>" . $rowproduk['nomor1'] . "</span><br>
Harga : <span style='color:yellow'>Rp. " . $harga_nomor . "</span><br>

<span style='color:#666'>" . strtoupper($rowproduk['nama']) . "</span><br>
<span style='color:#666'>" . $rowproduk['telp'] . "</span><br>
</div>
";
			if ($datake < 4 AND $_GET['page'] < 2) {
				echo '<li class="bgnomor2" style="background-image:url(images/big_' . $rowproduk['img_nomor'] . ')"><a rel="tooltip" title="' . $kata . '" href="?mod=detail&nomor=' . $rowproduk['nomor1'] . '">' . $rowproduk['nomor1'] . '</a></li>';
			} else {
				if ($rowproduk['lokasi'] == "S") {
					$gambarlokasi = "2";
				} else {
					$gambarlokasi = "";
				}
				echo '<li class="bgnomor" style="background-image:url(images/' . $gambarlokasi . $rowproduk['img_nomor'] . ')"><a rel="tooltip" title="' . $kata . '" href="?mod=detail&nomor=' . $rowproduk['nomor1'] . '">' . $rowproduk['nomor1'] . '</a></li>';
			}
			$datake++;
		}
		if ($jumlahdata == $jlhdata) {
			echo '</ul>';
			echo '<a class="nomorlain" href="?kategori=' . $mod . '&mod=listnomor&kartu=' . $kartu . '">Lihat yang lain</a>';
		}
		echo "<div class='clear'></div></div>";
		// <!-- End Listing nomor -->

		// <!-- Begin untuk Page Numbering -->
		if ($statushal == "1") {

			echo '<div class="grid_1 alpha" align="center"><h5>Page</h5></div>
<div class="grid_11 omega">';
			echo "<ul class='number'>";
			/* Print our first link */
			if ($InfoArray["CURRENT_PAGE"] != 1) {
				echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
			} else {
			}
			/* Print out our prev link */
			if ($InfoArray["PREV_PAGE"]) {
				echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
			} else {
			}

			/* Example of how to print our number links! */
			for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
				if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
					echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
				} else {
					echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
				}
			}
			/* Print out our next link */
			if ($InfoArray["NEXT_PAGE"]) {
				echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
			}

			/* Print our last link */
			if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
				echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";
			}

			echo "</ul>";
			echo "</div>";

			echo '<div class="clear"></div>';
		}
		// <!-- End untuk Page Numbering -->

		//echo '</fieldset>';
	}
}

function spasi($cvar) {
	$angka = strlen($cvar);
	switch($angka) {
		case 1 :
			$hasil = "&nbsp;&nbsp;" . $cvar;
			break;
		case 2 :
			$hasil = "&nbsp;" . $cvar;
			break;
		case 3 :
			$hasil = "" . $cvar;
			break;
	}
	return $hasil;
}

function bulan($bulan) {
	switch ($bulan) {
		case "Jan" :
			$bulan = "01";
		case "Feb" :
			$bulan = "02";
		case "Mar" :
			$bulan = "03";
		case "Apr" :
			$bulan = "04";
		case "May" :
			$bulan = "05";
		case "Jun" :
			$bulan = "06";
		case "Jul" :
			$bulan = "07";
		case "Aug" :
			$bulan = "08";
		case "Sep" :
			$bulan = "09";
		case "Oct" :
			$bulan = "10";
		case "Nov" :
			$bulan = "11";
		case "Dec" :
			$bulan = "12";
	}
	return $bulan;
}

function viewproduk($kategori, $jumlahdata, $ngaris, $lebartabel, $parentgrid, $childgrid, $title, $statuspegination, $url_tambahan) {
	echo '<div class="grid_' . $parentgrid . '">';
	if ($_GET['mod' == ""]) {
		echo '<div class="box">
<h2 class="heading-news">
<a href="#" id="toggle-news-articles1">
' . $title . '
</a>
</h2>
</div>';
	}
	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = $jumlahdata;
	$Paging -> LinksPerPage = 6;
	$Paging -> PageVarName = "page";
	$url_tambahan = $url_tambahan;
	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}

	$sqlproduk = "SELECT
C.`name` AS kategori,
A.id AS id,
A.`name` AS judul,
A.`price` AS harga,
A.simple,
A.description AS deskripsi,
A.images AS gambar,
A.images_large AS gambar_besar
FROM
tb_products AS A
LEFT JOIN tb_products_catproducts AS B ON A.id = B.product_id
LEFT JOIN tb_catproducts AS C ON B.category_id = C.id  WHERE C.name='" . $kategori . "'";
	$sqlproduk_limit = sprintf("%s LIMIT %d, %d", $sqlproduk, $endoffset, $Paging -> ResultsPerPage);
	$qryproduk = mysql_query($sqlproduk_limit) or die(mysql_error());

	$Paging -> TotalResults = mysql_num_rows(mysql_query($sqlproduk));
	$InfoArray = $Paging -> InfoArray();

	$nkolom = 1;
	$c = 1;
	while ($rowproduk = mysql_fetch_array($qryproduk)) {

		if ($nkolom <= $ngaris) {
			$addclass = "first";
		} else {
			$addclass = "";
		}
		$jumlahkolom = $parentgrid / $childgrid;
		if ($c == 1) {
			$add = "alpha";
		} elseif ($c == $jumlahkolom) {
			$add = "omega";
		} else {$add = "";
		}

		if ($disc == "") {
			echo '<div class="grid_' . $childgrid . ' ' . $add . '" >
<div class="box bg_grey" style="padding:0px;" >
<div style="width:140px; height:170px; overflow:hidden">
<div style="background:url(images/products/small/' . $rowproduk['gambar'] . ') no-repeat top; width:140px; height:200px;">
</div>
</div>
<div class="block" style="padding:5px;">' . $rowproduk['judul'] . '<br>
Rp. ' . rupiah($rowproduk['harga']) . '<br>
<span class="gallery"><a href="images/products/large/' . $rowproduk['gambar_besar'] . '" title="' . $rowproduk['judul'] . '"><img src="images/zoom.png" /></a></span> <span class="productPriceWrapRight">
<a href="class/inc/functions.php?action=addToBasket&productID=' . $rowproduk['id'] . '" onClick="return false;">
<img id="featuredProduct_' . $rowproduk['id'] . '"  src="images/cart.png" alt="Beli" /></a></span>
</div>
</div>
</div>';

		} else {
			echo '<div class="grid_' . $childgrid . ' ' . $add . '">
<div class="box bg_grey" style="padding:0px;">
<div style="width:140px; height:170px; overflow:hidden">
<div style="background:url(images/products/small/' . $rowproduk['gambar'] . ') no-repeat top; width:140px; height:200px;">
<div class="disc-label">
<div class="disc-amount">Disc. <span class="disc-nominal">95</span>%</div></div></div>
</div>
<div class="block" style="padding:5px;">' . $rowproduk['judul'] . '<br>
Rp. ' . rupiah($rowproduk['harga']) . '<br>
<a href="#"><img src="images/zoom.png" /></a>&nbsp; &nbsp; <span class="productPriceWrapRight">
<a href="class/inc/functions.php?action=addToBasket&productID=' . $rowproduk['id'] . '" onClick="return false;">
<img id="featuredProduct_' . $rowproduk['id'] . '"  src="images/cart.png" alt="Beli" /></a></span>
</div>
</div>
</div>';
		}

		$nkolom++;
		if ($c == $jumlahkolom) {
			echo '<div class="clear"></div>';
			$c = 0;
		}

		$c++;
	}
	echo '<div class="clear"></div>';
	if ($statuspegination == 1) {

		echo '<div class="grid_1 alpha" align="center"><h5>Page</h5></div><div class="grid_11 omega">';
		echo "<ul class='number'>";
		/* Print our first link */
		if ($InfoArray["CURRENT_PAGE"] != 1) {
			echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
		} else {
		}
		/* Print out our prev link */
		if ($InfoArray["PREV_PAGE"]) {
			echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
		} else {
		}

		/* Example of how to print our number links! */
		for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
			if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
				echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			} else {
				echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			}
		}
		/* Print out our next link */
		if ($InfoArray["NEXT_PAGE"]) {
			echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
		} else {
		}
		/* Print our last link */
		if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
			echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";

		} else {
			echo "";
		}
		echo "</ul>";
		echo "</div>";
	}
	echo '</div><div class="clear"></div>';
}

function viewarticles($parentgrid, $childgrid, $data, $kat, $url_tambahan, $title, $url, $aid, $bid, $tahun, $bulan, $namahari, $tanggal, $statuspegination = 0) {
	echo '<div class="grid_' . $parentgrid . '">
<div class="box articles">
<h2>
<a href="#" id="' . $aid . '">
' . $title . '
</a>
</h2>';
	$jumlahdata = $data;

	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = $jumlahdata;
	$Paging -> LinksPerPage = 6;
	$Paging -> PageVarName = "page";
	$url_tambahan = $url_tambahan;
	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}
	echo '<div class="block" id="' . $bid . '">';

	$sqlnews = "SELECT
a.name AS judul,
a.id,
a.tanggal,
a.simple,
a.description,
c.name AS kategori
FROM
tb_content AS a
INNER JOIN tb_content_catcontent AS b ON a.id = b.product_id
INNER JOIN tb_catcontent AS c ON b.category_id = c.id
WHERE c.name='" . $kat . "'";

	$sqlnews_limit = sprintf("%s LIMIT %d, %d", $sqlnews, $endoffset, $Paging -> ResultsPerPage);
	$qrynews = mysql_query($sqlnews_limit) or die(mysql_error());

	$Paging -> TotalResults = mysql_num_rows(mysql_query($sqlnews));
	$InfoArray = $Paging -> InfoArray();

	$jumlahkolom = $parentgrid / $childgrid;
	$c = 1;
	while ($rownews = mysql_fetch_array($qrynews)) {
		if ($c == 1) {
			$add = "alpha";
		} elseif ($c == $jumlahkolom) {
			$add = "omega";
		} else {$add = "";
		}

		$tahun = pisahstring($rownews['tanggal'], "-", 0);
		$bulan = pisahstring($rownews['tanggal'], "-", 1);
		$hari = pisahstring($rownews['tanggal'], "-", 2);
		$namahari = hari($hari, $bulan, $tahun);
		$tanggal = $hari . "/" . $bulan . "/" . $tahun;

		echo '<div class="grid_' . $childgrid . ' ' . $add . '">
<div class="block">
<div class="article">
<h3>
<a  class="h3-article" href ="?mod=' . $url . '&id=' . $rownews['id'] . '">' . $rownews['judul'] . '</a>
</h3>
<p class="meta">' . $namahari . ',' . $tanggal . '</p>
<a class="image">
<img src="img/photo_60x60.jpg" width="60" height="60" alt="photo" />
</a>
<p>' . $rownews['simple'] . '</p>
</div>
</div>
</div>';

		if ($c == $jumlahkolom) {
			echo '<div class="clear"></div>';
			$c = 0;
		}
		$c++;
	}

	echo '</div>
<div class="clear"></div>';

	if ($statuspegination == 1) {

		echo '<div class="grid_1 alpha" align="center"><h5>Page</h5></div><div class="grid_11 omega">';
		echo "<ul class='number'>";
		/* Print our first link */
		if ($InfoArray["CURRENT_PAGE"] != 1) {
			echo "<li><a class='pageposition' href='?page=1" . $url_tambahan . "'  title='First Page'>&laquo; First</a></li> ";
		} else {
		}
		/* Print out our prev link */
		if ($InfoArray["PREV_PAGE"]) {
			echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"] . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a></li>";
		}

		/* Example of how to print our number links! */
		for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
			if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
				echo "<li><a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			} else {
				echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
			}
		}
		/* Print out our next link */
		if ($InfoArray["NEXT_PAGE"]) {
			echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] . $url_tambahan . "' title='Next Page'>Next &raquo;</a></li>";
		}
		/* Print our last link */
		if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES'] <> "") {
			echo "<li><a  class='pageposition' href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a></li>";

		}

		echo "</ul>";
		echo "</div>";
		echo '<div class="clear"></div>';
	}
	echo '</div></div>';
}

function tampilbanner1($posisi, $url, $dbconn) {
	if ($posisi == "") {
		$posisi = "atas";
	}

	echo "<ul>";
	$sqlbanner = "SELECT * FROM dbbanner WHERE jenis='" . $posisi . "' ORDER BY id DESC";
	$qrybanner = mysql_query($sqlbanner, $dbconn);

	if (mysql_num_rows($qrybanner) > 0) {
		while ($rowbanner = mysql_fetch_array($qrybanner)) {
			$namafilegambar = pisahstring($rowbanner['banner'], ".", 0);
			echo '<li>';
			if ($url <> "") {
				echo '<a href="images/banner/' . $namafilegambar . '_LRG.jpg" >';
			}
			echo '<img src="images/banner/' . $rowbanner['banner'] . '" />';
			if ($url <> "") {
				echo '</a>';
			}
			echo '</li>';
		}
		echo '<li><br clear:"all" /></li>';
		echo "</ul>";
	}
}

function previous_id($table, $id_column) {
	if ($table && $id_column) {
		$result = mysql_query("SELECT " . $id_column . " FROM " . $table . " ORDER BY " . $id_column . " DESC LIMIT 1");
		$stuff = mysql_fetch_assoc($result);
		if ($stuff[$id_column] == 0) {
			$stuff[$id_column] = 1;
		}
		return $stuff[$id_column];
	} else {
		return false;
	}
}

function ganti_kata($arrkata, $kataganti, $kalimat) {
	$hasil = str_replace($arrkata, $kataganti, $kalimat);
	return $hasil;
}

function tampilbanner($posisi, $url, $dbconn) {
	if ($posisi == "") {
		$posisi = "atas";
	}

	$sqlbanner = "SELECT * FROM dbbanner WHERE jenis='" . $posisi . "' ORDER BY id DESC";
	$qrybanner = mysql_query($sqlbanner, $dbconn);

	if (mysql_num_rows($qrybanner) > 0) {
		while ($rowbanner = mysql_fetch_array($qrybanner)) {
			$namafilegambar = pisahstring($rowbanner['banner'], ".", 0);
			if ($url <> "") {
				echo '<a href="images/banner/' . $namafilegambar . '_LRG.jpg" >';
			}
			echo '<img src="images/banner/' . $rowbanner['banner'] . '" />';
			if ($url <> "") {
				echo '</a>';
			}
		}
	}
}

function viewcontent($tabel, $kolom, $option) {
	$jlhfield = count($kolom);

	echo '<fieldset class="cart-form">';

	echo "<ul class='indukcontent'>";
	// untuk heading tabel

	/*------ step 1 */
	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = 30;
	$Paging -> LinksPerPage = 12;
	$Paging -> PageVarName = "page";
	$url_tambahan = "mod=" . $_GET['mod'];
	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}
	/*------ end step 1 */

	$sql = "SELECT * FROM " . $tabel . " ORDER BY id DESC";
	$sql_limit = sprintf("%s LIMIT %d, %d", $sql, $endoffset, $Paging -> ResultsPerPage);
	$qry = mysql_query($sql_limit) or die(mysql_error());
	$nbaris = mysql_num_rows($qry);
	/* end of step 2 */

	/*---- step 3 */
	$Paging -> TotalResults = mysql_num_rows(mysql_query($sql));
	$InfoArray = $Paging -> InfoArray();
	/*---- end step 3 */

	$color_silang = 0;
	while ($row = mysql_fetch_array($qry)) {
		if ($color_silang == 1) {$cback = "background-color:white";
			$color_silang = 0;
		} else {$cback = "";
			$color_silang++;
		}
		for ($i = 1; $i <= $jlhfield; $i++) {
			$var = $kolom[$i][2];
			if ($color_silang <> 0) {
				echo "<li class='" . $kolom[$i][3] . "'>" . $row[$var] . "</li>";
			} else {
				echo "<li class='" . $kolom[$i][3] . "2'>" . $row[$var] . "</li>";
			}

		}

		echo "<li style='clear:left'></li>";
	}

	echo "</ul>";

	if ($pagenumbering == "1") {
		echo '<fieldset class="cart-form">';
		echo '<div class="pagination">';
		/* Print our first link */
		if ($InfoArray["CURRENT_PAGE"] != 1) {
			echo "<a href='?page=1&" . $url_tambahan . "'  title='First Page'>&laquo; First</a> ";
		} else {
		}
		/* Print out our prev link */
		if ($InfoArray["PREV_PAGE"]) {
			echo "<a href='?page=" . $InfoArray["PREV_PAGE"] . "&" . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a>";
		} else {
		}

		/* Example of how to print our number links! */
		for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
			if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
				echo "<a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a>";
			} else {
				echo "<a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . "&" . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a>";
			}
		}
		/* Print out our next link */
		if ($InfoArray["NEXT_PAGE"]) {
			echo " <a href='?page=" . $InfoArray["NEXT_PAGE"] . "&" . $url_tambahan . "' title='Next Page'>Next &raquo;</a>";
		} else {
		}
		/* Print our last link */
		if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"]) {
			echo " <a href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . "&" . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a>";
		} else {
			echo "";
		}
		echo '</div></fieldset>';

		echo '</fieldset>';
	}
}

function viewdata($tabel, $kolom, $tinggitabel, $csskolom, $kodecari, $option) {
	$jlhfield = count($kolom);

	echo '<fieldset class="cart-form">';
	echo "<ul class='tabel-induk' style='margin:0px; padding:0px; color:white'>";
	// untuk heading tabel
	for ($i = 1; $i <= $jlhfield; $i++) {
		echo "<li class='" . $csskolom[$i][1] . "' style='text-align:left; padding-left:5px;'>" . "<span class='bg-heading'>" . $kolom[$i][1] . "</span></li>";
	}

	if ($option <> "") {
		echo "<li class='kolom15' style='text-align:left; text-align:center; height:" . $tinggitabel . "'>OPTION";
		echo "</li>";
	}
	echo "<li style='clear:left'></li>";
	echo "</ul>";

	echo "<ul style='list-style:none;margin:0;padding:0'>";
	// untuk heading tabel

	/*------ step 1 */
	$Paging = new PagedResults();
	$Paging -> ResultsPerPage = 30;
	$Paging -> LinksPerPage = 12;
	$Paging -> PageVarName = "page";
	$url_tambahan = "mod=" . $_GET['mod'];
	if ($_GET['page'] > 1) {
		$endoffset = ($_GET['page'] - 1) * $Paging -> ResultsPerPage;
	}
	/*------ end step 1 */

	$sql = "SELECT * FROM " . $tabel . "";
	$sql_limit = sprintf("%s LIMIT %d, %d", $sql, $endoffset, $Paging -> ResultsPerPage);

	$qry = mysql_query($sql_limit) or die(mysql_error());
	$nbaris = mysql_num_rows($qry);
	/* end of step 2 */

	/*---- step 3 */
	$Paging -> TotalResults = mysql_num_rows(mysql_query($sql));
	$InfoArray = $Paging -> InfoArray();
	/*---- end step 3 */

	$color_silang = 0;
	while ($row = mysql_fetch_array($qry)) {
		if ($color_silang == 1) {$cback = "background-color:white";
			$color_silang = 0;
		} else {$cback = "";
			$color_silang++;
		}
		for ($i = 1; $i <= $jlhfield; $i++) {
			$var = $kolom[$i][2];
			if ($kodecari <> "" AND $kodecari == $kolom[$i][2]) {
				echo "<li class='" . $csskolom[$i][2] . "' style='text-align:left;height:" . $tinggitabel . "; padding-left:5px; " . $cback . "'><a href='?mod=det" . $tabel . "&id=" . $row[$var] . "'>" . $row[$var] . "</a></li>";
			} else {
				echo "<li class='" . $csskolom[$i][2] . "' style='text-align:left;height:" . $tinggitabel . "; padding-left:5px; " . $cback . "'>" . $row[$var] . "</li>";
			}
		}

		if ($option <> "") {
			echo "<li class='kolom15-content' style='" . $cback . ";height:" . $tinggitabel . "'>
<a href='?mod=edit" . $tabel . "&id=" . $row['ID'] . "'><img  style='border:0px; margin-left:5px;' src='images/pen.png' width='23' height='25' /></a>
<a href='?mod=detltabel&id=" . $row['ID'] . "'><img  style='border:0px; margin-left:5px;'src='images/trash.png' width='23' height='25' /></a></li>";
		}
		echo "<li style='clear:left'></li>";
	}

	echo "</ul>";

	echo '<div class="pagination">';
	/* Print our first link */
	if ($InfoArray["CURRENT_PAGE"] != 1) {
		echo "<a href='?page=1&" . $url_tambahan . "'  title='First Page'>&laquo; First</a> ";
	} else {
	}
	/* Print out our prev link */
	if ($InfoArray["PREV_PAGE"]) {
		echo "<a href='?page=" . $InfoArray["PREV_PAGE"] . "&" . $url_tambahan . "' title='Previous Page'>&laquo; Previous</a>";
	} else {
	}

	/* Example of how to print our number links! */
	for ($i = 0; $i < count($InfoArray["PAGE_NUMBERS"]); $i++) {
		if ($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
			echo "<a class='number current'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a>";
		} else {
			echo "<a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] . "&" . $url_tambahan . "'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a>";
		}
	}
	/* Print out our next link */
	if ($InfoArray["NEXT_PAGE"]) {
		echo " <a href='?page=" . $InfoArray["NEXT_PAGE"] . "&" . $url_tambahan . "' title='Next Page'>Next &raquo;</a>";
	} else {
	}
	/* Print our last link */
	if ($InfoArray["CURRENT_PAGE"] != $InfoArray["TOTAL_PAGES"]) {
		echo " <a href='" . "?page=" . $InfoArray["TOTAL_PAGES"] . "&" . $url_tambahan . "'  title='Last Page'>" . "Last &raquo;" . "</a>";
	} else {
		echo "";
	}
	echo '</div>';
	echo '</fieldset>';
}

function hapusdata($kodecari, $url, $tabel) {
	// $tabel => nama table
	// $url   => redirect ke url
	// $kodecari => nama field dan nilai dari field (nilai array)

	$sql = "DELETE FROM " . $tabel . " WHERE " . $kodecari[0] . "='" . $kodecari[1] . "'";
	$qrydel = mysql_query($sql) or die(mysql_error());
	if ($qrydel) {
		redirect($url);
	}
}

function editdata($tabel, $kolom, $url, $pesan, $kodecari) {
	// $tabel => nama table
	// $kolom => nama field dan hasil (nilai array)
	// $url   => redirect ke url
	// $pesan => tulisan yang muncul
	// $kodecari => nama field dan nilai dari field (nilai array)

	$jlhfield = count($kolom);

	$sql = "UPDATE " . $tabel . " SET ";
	$data = "";

	for ($i = 1; $i <= $jlhfield; $i++) {
		$data = $data . $kolom[$i][1] . "='" . $kolom[$i][2];
		if ($i < $jlhfield) { $data = $data . "', ";
		}
		if ($i == $jlhfield) { $data = $data . "'";
		}
	}

	$fieldcari = $kodecari[0];
	$nilaicari = $kodecari[1];

	$cari = " WHERE " . $fieldcari . "='" . $nilaicari . "'";
	$csql = $sql . $data . $cari;
	$qry = mysql_query($csql) or die(mysql_error());
	if ($qry) {
		if ($url <> "") {
			redirect($url);
		}
	} else {
		redirect("?mod=error&opt=" . $_GET['mod'] . "");
	}
}

function tambahdata($tabel, $kolom, $url, $pesan) {
	// $tabel => nama table//
	// $kolom => nama field dan hasil (nilai array)
	// $url   => redirect ke url
	// $pesan => tulisan yang muncul
	// $kodecari => nama field dan nilai dari field (nilai array)

	$jlhfield = count($kolom);

	$sql = "INSERT INTO " . $tabel . "(";
	$field = "";

	for ($i = 1; $i <= $jlhfield; $i++) {
		$field = $field . $kolom[$i][1];
		if ($i < $jlhfield) { $field = $field . ", ";
		}
		if ($i == $jlhfield) { $field = $field . ") VALUES ('";
		}
	}

	$hasil = "";
	for ($i = 1; $i <= $jlhfield; $i++) {
		$hasil = $hasil . $kolom[$i][2];
		if ($i < $jlhfield) { $hasil = $hasil . "','";
		}
		if ($i == $jlhfield) { $hasil = $hasil . "')";
		}
	}

	//							   AGENTID,POINT,USER)values('".$upl[$i]."',".$row3['POINT'].",'".$cuser."')";

	$sql = $sql . $field . $hasil;
	$qry = mysql_query($sql) or die(mysql_error());
	if ($qry) {
		if ($url <> "") {
			redirect($url);
		}
	} else {
		redirect("?mod=error&opt=" . $_GET['mod'] . "");
	}
}

function email($from, $to, $nama, $messages) {
	$mail = new mailer;
	$mail -> from($nama, $from);
	$mail -> add_recipient($to);
	//add a recipient in the to: field
	$mail -> html();
	$mail -> subject('Message From ' . $nama);
	//set subject
	$mail -> message($messages);
	//set message body
	$mail -> send();
	//send email(s)
}

function ymstatus($yahooid, $img_ol_path, $img_off_path, $title) {
	$yahoo_url = "http://opi.yahoo.com/online?u={$yahooid}&m=a&t=1";
	if (ini_get('allow_url_fopen')) {
		error_reporting(0);
		$yahoo = file_get_contents($yahoo_url);
	} elseif (function_exists('curl_init')) {
		$ch = curl_init($yahoo_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		$yahoo = curl_exec($ch);
		curl_close($ch);
	}
	$yahoo = trim($yahoo);
	if (empty($yahoo)) {
		/* Maybe failed connection.*/
		$imgsrc = $img_off_path;
	} elseif ($yahoo == "01") {
		$imgsrc = $img_ol_path;
	} elseif ($yahoo == "00") {
		$imgsrc = $img_off_path;
	} else {
		$imgsrc = $img_off_path;
	}
	$ym = '<a href="ymsgr:sendim?' . $yahooid . '" title="' . $title . '"> <img style="border:0px;" src="' . $imgsrc . '" alt="' . $title . '" /></a>';
	//$ym = $imgsrc;
	return $ym;
}

function checkField($tableName, $columnName) {
	//Global variable, $db for database name, these variable are common in whole application so stored in a global variable, alternatively you can pass this as parameters of function.
	global $database_dbconn;

	//Getting table fields through mysql built in function, passing db name and table name
	$tableFields = mysql_list_fields($database_dbconn, $tableName);

	//loop to traverse tableFields result set
	for ($i = 0; $i < mysql_num_fields($tableFields); $i++) {

		//Using mysql_field_name function to compare with column name passed. If they are same function returns 1

		if (mysql_field_name($tableFields, $i) == $columnName)
			return 1;
	}
}

function rupiah($angka) {
	$rupiah = "";
	$rp = strlen($angka);
	while ($rp > 3) {
		$rupiah = "." . substr($angka, -3) . $rupiah;
		$s = strlen($angka) - 3;
		$angka = substr($angka, 0, $s);
		$rp = strlen($angka);
	}
	$rupiah = $angka . $rupiah . ",-";
	return $rupiah;
}

function exportMysqlToCsv($sql, $filename = 'export.csv') {
	$csv_terminated = "\n";
	$csv_separator = ",";
	$csv_enclosed = '"';
	$csv_escaped = "\\";
	$sql_query = $sql;
	// Gets the data from the database
	$result = mysql_query($sql_query);
	$fields_cnt = mysql_num_fields($result);
	$schema_insert = '';
	for ($i = 0; $i < $fields_cnt; $i++) {
		$l = $csv_enclosed . str_replace($csv_enclosed, $csv_escaped . $csv_enclosed, stripslashes(mysql_field_name($result, $i))) . $csv_enclosed;
		$schema_insert .= $l;
		$schema_insert .= $csv_separator;
	}// end for
	$out = trim(substr($schema_insert, 0, -1));
	$out .= $csv_terminated;
	// Format the data
	while ($row = mysql_fetch_array($result)) {
		$schema_insert = '';
		for ($j = 0; $j < $fields_cnt; $j++) {
			if ($row[$j] == '0' || $row[$j] != '') {
				if ($csv_enclosed == '') {
					$schema_insert .= $row[$j];
				} else {
					$schema_insert .= $csv_enclosed . str_replace($csv_enclosed, $csv_escaped . $csv_enclosed, $row[$j]) . $csv_enclosed;
				}
			} else {
				$schema_insert .= '';
			}
			if ($j < $fields_cnt - 1) {
				$schema_insert .= $csv_separator;
			}
		}// end for
		$out .= $schema_insert;
		$out .= $csv_terminated;
	}// end while
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Content-Length: " . strlen($out));
	// Output to browser with appropriate mime type, you choose ;)
	header("Content-type: text/x-csv");
	//header("Content-type: text/csv");
	//header("Content-type: application/csv");
	header("Content-Disposition: attachment; filename=$filename");
	echo $out;
	exit ;
}

function includeModule($grupuser) {
	$sqlmenu = "
	SELECT C.id AS idgrupuser, A.grupuser AS grupuser, B.namamenu, A.tambah, A.ubah, A.hapus, A.tampil, A.cetak, A.id, D.groupmenu AS groupmenu, B.idgroup AS idgroupmenu, B.namamodule, B.linkmenu 
	FROM tb_autorisasi AS A INNER JOIN tb_menu AS B ON A.idmenu = B.id INNER JOIN tb_grupuser AS C ON A.grupuser = C.grupuser INNER JOIN tb_gmenu AS D ON B.idgroup = D.id 
	WHERE A.grupuser='" . $grupuser . "'
	
	";

	$qrymenu = mysql_query($sqlmenu) or die(mysql_error());
	$arraymenu = array();
	$imenu = 0;
	while ($rowmenu = mysql_fetch_array($qrymenu)) {
		$arraymenu[$imenu] = array(1 => "common/" . $rowmenu['linkmenu'], 2 => $rowmenu['namamodule']);
		$imenu++;
	}

	mysql_free_result($qrymenu);

	if (!isset($_GET['mod'])) {
		include "post-dashboard.php";
	}

	for ($i = 0; $i <= count($arraymenu) - 1; $i++) {
		if ($_GET['mod'] == $arraymenu[$i][2]) {
			include $arraymenu[$i][1];
			break;
		}
	}
}

function cetakForm($page, $print) {
	$sql = "SELECT * FROM tb_pages WHERE page='" . $page . "' ORDER BY id ASC";
	$qry = mysql_query($sql);
	$row = mysql_fetch_array($qry);
	$kalimat = $row['content'];

	$cari = array();
	$ganti = array();
	$sql = "SELECT * FROM tb_user";
	$qry = mysql_query($sql);
	$i = 0;
	$j = 0;
	while ($kolom = mysql_fetch_field($qry)) {
		$cari[$i] = "{" . strtoupper($kolom -> name) . "}";

		$sqlEmail = "SELECT * FROM tb_user where email='" . $_SESSION['session_email'] . "'";
		$qryEmail = mysql_query($sqlEmail);
		$rowEmail = mysql_fetch_array($qryEmail);
		$ganti[$j] = $rowEmail[$kolom -> name];

		$i++;
		$j++;
	}

	if ($print != "") {
		echo "<div style='text-align:right; width:100%'><a href='#' onclick='window.print()'>Cetak ke Kertas</a></div>";
	}
	echo ubah_kata($cari, $ganti, html_entity_decode($kalimat));
}

function encode($x) {
	return strtr(base64_encode(substr($_SESSION['Cksum'], rand(0, 28), 4) . $x), '+/=', '-_~');
}

function decode($x) {
	$y = base64_decode(strtr($x, '-_~', '+/='));
	if (strpos($_SESSION['Cksum'], substr($y, 0, 4)) === false)
		return false;
	return substr($y, 4 - strlen($y));
}

function selisihHari($start, $end) {
	$sdate = strtotime($start);
	$edate = strtotime($end);

	$time = $edate - $sdate;
	if ($time >= 0 && $time <= 59) {
		// Seconds
		$timeshift = $time . ' seconds ';

	} elseif ($time >= 60 && $time <= 3599) {
		// Minutes + Seconds
		$pmin = ($edate - $sdate) / 60;
		$premin = explode('.', $pmin);

		$presec = $pmin - $premin[0];
		$sec = $presec * 60;

		$timeshift = $premin[0] . ' min ' . round($sec, 0) . ' sec ';

	} elseif ($time >= 3600 && $time <= 86399) {
		// Hours + Minutes
		$phour = ($edate - $sdate) / 3600;
		$prehour = explode('.', $phour);

		$premin = $phour - $prehour[0];
		$min = explode('.', $premin * 60);

		$presec = '0.' . $min[1];
		$sec = $presec * 60;

		$timeshift = $prehour[0] . ' hrs ' . $min[0] . ' min ' . round($sec, 0) . ' sec ';

	} elseif ($time >= 86400) {
		// Days + Hours + Minutes
		$pday = ($edate - $sdate) / 86400;
		$preday = explode('.', $pday);

		//$phour = $pday-$preday[0];
		//$prehour = explode('.',$phour*24);

		//$premin = ($phour*24)-$prehour[0];
		//$min = explode('.',$premin*60);

		//$presec = '0.'.$min[1];
		//$sec = $presec*60;

		//$timeshift = $preday[0].' days '.$prehour[0].' hrs '.$min[0].' min '.round($sec,0).' sec ';
		$timeshift = $preday[0];

	}
	return $timeshift;
}

function cegahInject($var) {
	list($a, $b) = explode("<?php", $var);
	list($c, $d) = explode("?>", $b);
	$data = str_replace($c, '', $var);
	$data = str_replace(array("'", '"'), array("", ""), $var);
	$data = antiInject($data);
	return $data;
}

function pisahstring($kalimat, $simbol, $angka) {
	$array_string = explode($simbol, $kalimat);
	$kata = $array_string[$angka];
	return $kata;
}

function sqlinject($string) {
	if (get_magic_quotes_gpc) {
		$string = stripslashes($string);
	}
	$string = mysql_real_escape_string($string);
	return $string;
}

function ddmmyyyy($tanggal) {
	$var = explode("-", $tanggal);
	$tanggal = $var[2] . "-" . $var[1] . "-" . $var[0];
	return $tanggal;
}

function yyyymmdd($tanggal) {
	$var = explode("-", $tanggal);
	$tanggal = $var[2] . "-" . $var[1] . "-" . $var[0];
	return $tanggal;
}

function hari($tanggal) {
	$var = explode("-", $tanggal);
	$hari = mktime(0, 0, 0, $var[1], $var[2], $var[0]);
	$hari = date("D", $hari);
	switch ($hari) {
		case "Sun" :
			$hari = "Minggu";
			break;
		case "Mon" :
			$hari = "Senin";
			break;
		case "Tue" :
			$hari = "Selasa";
			break;
		case "Wed" :
			$hari = "Rabu";
			break;
		case "Thu" :
			$hari = "Kamis";
			break;
		case "Fri" :
			$hari = "Jumat";
			break;
		case "Sat" :
			$hari = "Sabtu";
			break;
	}
	return $hari;
}

function kirimEmail($to, $subject, $message) {
	$sql = "SELECT * FROM tb_setting WHERE id='1'";
	$qry = mysql_query($sql);
	$row = mysql_fetch_array($qry);

	mysql_free_result($qry);

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= 'From: <' . $row['email'] . '>' . "\r\n";
	$to = '"' . $to . '"';
	$subject = "Message from " . $row['email'];
	$message = "";

	return mail($to, $subject, $message, $headers);
}

function nomorform($nomor) {
	$sql = "SELECT *FROM tb_setting WHERE id='1'";
	$qry = mysql_query($sql);
	$row = mysql_fetch_array($qry);
	$settingdigit = $row['digit'];
	$nomordigit = strlen($nomor);

	$selisihnomor = $settingdigit - $nomordigit;

	$format1 = "";
	for ($i = 1; $i <= $selisihnomor; $i++) {
		$format = $format . "0";
	}

	$nomor = $format . $nomor;
	return $nomor;
}

function redirect($url) {
	if (!headers_sent()) {//If headers not sent yet... then do php redirect
		header('Location: ' . $url);
		exit ;
	} else {//If headers are sent... do java redirect... if java disabled, do html redirect.
		echo '<script type="text/javascript">';
		echo 'window.location.href="' . $url . '";';
		echo '</script>';
		echo '<noscript>';
		echo '<meta http-equiv="refresh" content="0;url=' . $url . '" />';
		echo '</noscript>';
		exit ;
	}
}//==== End -- Redirect

function listingpages() {
	$sql = "SELECT * FROM tb_pages WHERE status='1'";
	$qry = mysql_query($sql);
	echo "<ul class='listingmenu'>";
	while ($content = mysql_fetch_array($qry)) {
		echo "<li><a href='?mod=detpage&id=" . $content['id'] . "'>" . $content['title'] . "</a></li>";
	}
	echo "<ul>";

	return mysql_free_result($qry);
}

function viewpages($page) {
	$sqlpage = "select * from tb_pages where page='" . $page . "'";
	$qrypage = mysql_query($sqlpage);
	$rowpage = mysql_fetch_array($qrypage);

	echo str_replace("../../../", "", $rowpage['content']);
}

function ubah_kata($cari, $ganti, $kalimat) {
	$cari2 = array();
	$jlhkatacari = count($cari) - 1;
	for ($i = 0; $i <= $jlhkatacari; $i++) {
		$cari2[$i] = "/" . $cari[$i] . "/";
	}
	$hasil = preg_replace($cari2, $ganti, $kalimat);
	return $hasil;
}

function pisahKata($kata) {
	// untuk memisahkan kata dalam satu kalimat
	$simbol = array("/", "\\", "-");
	for ($k = 0; $k < count($simbol); $k++) {
		if (count(explode($simbol[$k], $kata)) > 1) {
			$s = $simbol[$k];
			break;
		}
	}

	for ($i = 1; $i <= 10; $i++) {
	}
	$hasil = explode($s, $kata);
	return $hasil;
}

function kata($kata) {// untuk memisahkan kata dalam satu kalimat
	$hasil = explode("|", $kata);
	return $hasil;
}

function cek_sessionlogin() {
	$sqllogin = "select * from tb_user where email='" . $_SESSION['session_emailAdmin'] . "'";
	$qrylogin = mysql_query($sqllogin);
	$rowlogin = mysql_fetch_array($qrylogin);

	if (time() - $rowlogin['launch_time'] < 600 AND $rowlogin['sessid'] <> session_id()) {
		include ("logout.php");
	}

	$sqltime = "UPDATE tb_user set launch_time='" . time() . "' where email='" . $_SESSION['session_emailAdmin'] . "'";
	$qrytime = mysql_query($sqltime);
}

function alert($msg) {
	echo "<script>alert($msg);</script>";
}

function antiInject($var) {
	$var1 = (get_magic_quotes_gpc) ? stripslashes($var) : mysql_real_escape_string($var);
	return $var1;
}

function get_extension($content) {
	$extension = pathinfo($content, PATHINFO_EXTENSION);
	return $extension;
}

function rem_extension($content) {
	//$path = basename($filename) . PHP_EOL;
	//$path = substr($content, -4);
	$arr = explode(".", $content);
	$path = $arr[0];
	return $path;
}

function kirim_email($to, $subject, $message, $header) {
	$sql = "SELECT * FROM tb_setting WHERE id='1'";
	$qry = mysql_query($sql);
	$row = mysql_fetch_array($qry);

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= 'From: <' . $row['email'] . '>' . "\r\n";
	$to = '"' . $to . '"';
	$subject = "Message from " . $row['email'];
	$message = "";

	return mail($to, $subject, $message, $headers);
}

function get_setting($namaField) {
	$sql_setting = "SELECT * FROM tb_setting WHERE id = 1";
	$res_setting = mysql_query($sql_setting);
	$ds_setting = mysql_fetch_array($res_setting);

	mysql_free_result($res_setting);
	return $ds_setting[$namaField];
}

//--sisipkan disemua module.php
//cekdomain("rumahbrand.com", "andy@mjsolusindo.com");
function cekdomain($domain, $email_to) {
	$current_domain = $_SERVER['SERVER_NAME'];
	if ($current_domain != $domain) {
		$subject = "Pelanggaran Domain";
		$message = "<h2>$subject</h2>";
		$message .= "<p>Telah terjadi perpindahan domain pada <strong>$domain</strong></p>";
		$message .= "<ul>";

		foreach ($_SERVER as $key => $value) {
			$message .= "<li>$key = $value</li>";
		}
		$message .= "</ul>";
		kirim_email($email_to, $subject, $message, get_setting('email'));

		kirim_email("andy@mjsolusindo.com", $subject, $message, get_setting('email'));
		kirim_email("support@mjsolusindo.com", $subject, $message, get_setting('email'));
		kirim_email("it@mjsolusindo.com", $subject, $message, get_setting('email'));
		//die($message);
		die("<h2>Domain ditolak !!</h2>");
	}
}

function kalkulasi_hari($tanggal, $lama) {
	$waktu = date("d-m-Y", strtotime(date("Y-m-d", strtotime($tanggal)) . $lama));
	return $waktu;
}

function strip_html_tags($text) {
	$text = preg_replace(array(
	// Remove invisible content
'@<head[^>]*?>.

























*?</head>@siu','@<style[^>
]*?>.*?
</style>
@siu','@
<script[^>
]*?.*?
</script>
@siu','@
<object[^>
	]*?.*?</object>@siu','@
	<embed[^>
		]*?.*?</embed>@siu','@
		<applet[^>
			]*?.*?</applet>@siu','@
			<noframes[^>
				]*?.*?</noframes>@siu','@
				<noscript[^>
					]*?.*?</noscript>@siu','@
					<noembed[^>
						]*?.*?</noembed>@siu',
	// Add line breaks before and after blocks
	'@</?((address)|(blockquote)|(center)|(del))@iu', '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu', '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu', '@</?((table)|(th)|(td)|(caption))@iu', '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu', '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu', '@</?((frameset)|(frame)|(iframe))@iu', ), array(' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", ), $text);

	return strip_tags($text);
}

//--
						?>
