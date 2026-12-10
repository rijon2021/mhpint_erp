<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div class="col-sm-12">
    <div class="pull-left" style="width: 700px;">
        <table>
            <tr style="height:30px;">
                <td style="width: 53px;">Branch</td>
                <td>
                    <?php
                        if(count($pbStatus)==TOTAL_BRANCH){$haveSelect='All Branch';}else{$haveSelect='n';}
                        $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"',$haveSelect);?>
                </td>
                <td> 
                    &nbsp; From  <input type="text" style="width: 72px;margin:3px 2px;" id="startdate" class="cdatepicker">
                      To  <input type="text" style="width: 72px;margin:3px 2px;" id="enddate" class="cdatepicker">
                     Export &nbsp; <?php $erp->reportDownloadButton();?> &nbsp; 
                </td>
				<td>
					<select id="search_type" class="search_select_drop">
                        <option value="s">Summary</option>
                        <option value="d">Details</option>
                    </select>
				</td>
            </tr>
		</table>
		<table>
            <tr>
                <td style="width: 53px">&nbsp;</td>
                <td>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="search_select_drop width150">
                        <option value="grand">All Customer</option>
                        <option value="salse_by_cus">Customer</option>
                        <option value="sales_persons">Salespersons</option>
                        <!--<option value="cat_all">All Category</option>-->
                        <option value="cat">Category</option>
                        <option value="item">Item</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none;margin:0 3px;">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop"><option value="">Loading..</option></select>
                    </div>
                    <div id="pur_multi_field" style="display: none;margin:0 3px;"></div>
					
                </td>
				<td><input type="button" onclick="profit_details_report('','')" class="btn btn-success" value="Search" style="margin:0 3px;"></td>
            </tr>


        </table>
    </div>
    <div class="pull-right" id="f_total"></div>
    </div>
<div id="message_show_box"><?php show_msg();?></div>
<div id="profit_details_report" class="col-sm-12 small_image report_table"></div>