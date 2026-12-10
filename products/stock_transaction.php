<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    <?php if(isset($_GET['p_code'])){ ?>$(document).ready(function(){stock_transaction();});<?php } ?>
</script>
<table style="margin-bottom:5px;">
	<tr style="height:30px;">
		<td class="al_right">Branch : &nbsp; </td>
		<td>
			<?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?>
		</td>
		<td colspan="4"> 
			&nbsp; From  <input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker">
			
			&nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">
			
			&nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
			
		</td>
	</tr>
	
	<tr>
		<td class="al_right"> Report Type : &nbsp; </td>
		<td>
			<select id="st_type" class="width100 search_select_drop">
				<option value="s">Summary</option>
				<option value="d">Details</option>
			</select>
		</td>
		<td> 
			&nbsp; Transaction Type &nbsp; 
			
			<select id="tr_type" class="width100 search_select_drop">
				<option value="">All</option>
				<option value="<?=PRODUCT_ST_CH_BY_SELL?>">Sales</option>
				<option value="<?=PRODUCT_ST_CH_BY_PURCHASE?>">Purchase</option>
				<option value="<?=PRODUCT_ST_CH_BY_TRANSFER_IN?>">Receive</option>
				<option value="<?=PRODUCT_ST_CH_BY_TRANSFER_OUT?>">Transfer</option>
				<option value="<?=PRODUCT_ST_CH_BY_SELL_RETURN?>">Sales Return</option>
				<option value="<?=PRODUCT_ST_CH_BY_PURCHASE_RETURN?>">Purchase Return</option>
				<option value="<?=PRODUCT_ST_CH_BY_SELL_EDIT?>">Sale Edit</option>
				<option value="<?=PRODUCT_ST_CH_BY_PURCHASE_EDIT?>">Purchase Edit</option>
			</select>
			 &nbsp;
		</td>
		<td>
			
		</td>
		<td> 
			<?php $db->dropdownInput(3,'c_brand','brID','brTitle','','search_select_drop','',' onchange="product_brand_cat_change()"');?>
			 &nbsp;
		</td>
		<td> <select id="c_cate" class="width100 search_select_drop"><option value="">Select</option></select></td>
		<td> <input type="button" onclick="stock_transaction('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
	</tr>
</table>
 <div id="stock_transaction" class="col-sm-12 small_image"></div>

