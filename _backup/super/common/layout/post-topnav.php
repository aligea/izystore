<?php
$sqlgmenu="SELECT D.id,D.url,D.urut, A.grupuser, B.nama, A.idmenu,B.email, C.namamenu, C.namamodule, C.linkmenu, C.idgroup, C.status, D.groupmenu
FROM tb_autorisasi A
INNER JOIN tb_user B ON A.grupuser = B.grupuser
INNER JOIN tb_menu C ON A.idmenu = C.id
INNER JOIN tb_gmenu D ON D.id = C.idgroup where B.email='".$_SESSION['session_emailAdmin']."' GROUP BY D.groupmenu ORDER BY D.urut ASC";
$qrygmenu=mysql_query($sqlgmenu);
?>
				<ul class="nav main">
				<?php
                $arrGmenu=array();
                $i=0;
                while($rowgmenu=mysql_fetch_array($qrygmenu)){
                    $groupmenu = $rowgmenu['groupmenu'];
                    $id = $rowgmenu['id'];
                    $arrGmenu[$i]=$id;
                    echo $artGmenu[$i];
                    $i++;
                ?>  
                <li><a class="tabnav-active" href="<?php echo $rowgmenu['url']; ?>"><?php echo $rowgmenu['groupmenu']; ?></a>
                
                <?php
				$sqlsub="SELECT A.grupuser, B.nama, A.idmenu,B.email, C.namamenu, C.namamodule, C.linkmenu, C.idgroup, C.status, D.groupmenu
FROM tb_autorisasi A
INNER JOIN tb_user B ON A.grupuser = B.grupuser
INNER JOIN tb_menu C ON A.idmenu = C.id
INNER JOIN tb_gmenu D ON D.id = C.idgroup where C.idgroup='".$rowgmenu['id']."' AND C.status ='Y' AND B.email='".$_SESSION['session_emailAdmin']."'";

				$qrysub=mysql_query($sqlsub);
				if(mysql_num_rows($qrysub)>0){
				echo "<ul>";	
				while($rowsub=mysql_fetch_array($qrysub)){
					echo '<li><a href="?mod='.$rowsub['namamodule'].'">'.$rowsub['namamenu'] .'</a></li>';
                }
				echo "</ul>";
				}
                ?>
                </li>
        		<?php } ?>
                <li class="secondary">
				<a href="http://www.izywebstore.com" title="Izy Webstore | Using 960 Grid System">Izy Webstore : It's Izy to sell Online</a></li>
				</ul>
