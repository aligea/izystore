<?php /* Smarty version Smarty-3.0.8, created on 2015-11-10 10:33:21
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/lappenjualanbarang/print-lappenjualanbarang.tpl" */ ?>
<?php /*%%SmartyHeaderCode:147505641658161b741-73677423%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2e58341e666e8fd83afa00b49679137e2c2d6281' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/lappenjualanbarang/print-lappenjualanbarang.tpl',
      1 => 1447125623,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '147505641658161b741-73677423',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" media="print" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<!-- Favicon -->
<link rel="shortcut icon" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/favicon.ico" />
</head>
<body>
<div class="container">

<table width="100%">
            	<tr valign="top">
                	<td width="60%">
                    	<img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['logo']);?>
" width="250px" />
                        <div><strong><?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
</strong></div>
                        <div><em><?php echo $_smarty_tpl->getVariable('allsettings')->value['alamat'];?>
</em></div>
                        <div><em>Telp. <?php echo $_smarty_tpl->getVariable('allsettings')->value['telpon'];?>
</em></div>
                        <div><em>Email. <?php echo $_smarty_tpl->getVariable('allsettings')->value['email'];?>
</em></div>
                    </td>
                    <td valign="top">
			        	<h3 align="center" class="heading2">Lap. Penjualan Barang</h3>
                        <table class="table">
                            <tr>
                                <td>Periode</td>
                                <td>:</td>
                                <td><?php echo $_smarty_tpl->getVariable('tglmulsi')->value;?>
 / <?php echo $_smarty_tpl->getVariable('tglakhir')->value;?>
</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
  
  <div class="table-responsive">
  <?php $_template = new Smarty_Internal_Template("modules/lappenjualanbarang/post-lappenjualanbarang.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
  </div>
</div>
<style>
.table-responsive{
overflow-y:auto;
}
</style>
</body>
</html>
