<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data); ?>
<div id="message_show_box"></div>
<div id="message_show_box"><?php show_msg();?></div>
<div class="col-sm-12">
    <div class="col-sm-9">
        <table>
		
			<tr style="height:30px;">
				<td style="width:55px;">&nbsp; Branch &nbsp;</td>
                <td style="width:120px;"><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch');?></td>
                <td colspan="2"> 
					&nbsp; From  <input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker">
					
					&nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">
					
					&nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
					
				</td>
			</tr>
		
		
			<tr>
				<td>&nbsp;</td>
				<td>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop">
                        <option value="all">All Customers</option>
                        <option value="cus_sale_am">Customers -Sales</option>
                        <option value="cus_sale_prd">Customers -Products</option>
                        <option value="sale_by_us">Salesperson -Sales</option>
                        <option value="sale_by_pr">Salesperson -Products</option>
                        <option value="cat_all">All Category</option>
                        <option value="cat">Category</option>
                        <option value="item">Item</option>
                    </select>
                </td>
				
                <td id="custom_filter" style="display: none">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop width150">
                            <option value="">Loading..</option>
                        </select>
                    </div>
                    <div id="pur_multi_field" style="display: none;margin:0 4px;">
                    </div>
                </td>
                <td> <input type="button" onclick="salesperson_sales_report()" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
            
        </table><br>
        
    </div>
	<div class="col-sm-3">
		<div class="pull-right" id="f_total"></div>
	</div>
	<div id="salesperson_sales_report" class="col-sm-12 small_image small_image"></div>
</div>