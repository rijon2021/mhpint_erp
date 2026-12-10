<?php
    $pbStatus=$db->modulePermission(66,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
			<tr style="height:30px;">
				<td>&nbsp; Branch &nbsp;</td>
                <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','','All Branch');?></td>
                <td colspan="2"> 
					&nbsp; From  <input type="text" style="width: 72px;margin:0px 6px;" id="startdate" class="cdatepicker">
					&nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">
					&nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>	
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td>
                    <select id="filter_by" class="width150 search_select_drop" onchange="purchase_summery_type_change()">
                        <option value="grand">Grand Details</option>
                        <option value="sup_pur_am">Supplier</option>
                        <!--<option value="pur_by_am">Purchase By</option>
                        <option value="pur_cat">Category</option>
                        <option value="item">Item</option>-->
                    </select>
                    &nbsp;
                </td>
                <td id="custom_filter" style="display: none">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop" style="width: 150px;">
                            <option value="">Loading..</option>
                        </select>
                    </div>
                    <div id="pur_multi_field" style="display: none">
                    </div>
                </td>
                <td>&nbsp; <input type="button" onclick="pur_details_report()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div class="col-lg-2 pull-right" id="f_total" style="margin-top:-35px;"></div>
        <div id="message_show_box"><?php show_msg();?></div>
        <div id="pur_details_report" class="col-sm-12 small_image"></div>
    </div>
</div>