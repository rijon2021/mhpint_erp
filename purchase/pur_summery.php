<?php
    $pbStatus=$db->modulePermission(65,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>

<div class="col-sm-12">
    <div class="col-sm-9">
        <table>
            <tr style="height:30px;">
                <td>&nbsp; Branch &nbsp;</td>
                <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','','All Branch');?></td>
                <td colspan="2"> 
                    &nbsp; From  <input type="text" style="width: 72px;margin:0px 6px;" id="startdate" class="cdatepicker">
                    &nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">
                    &nbsp; Export &nbsp; <?php $erp->reportDownloadButton();?>
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop" >
                        <option value="grand_pur">Grand Purchase</option>
                        <option value="all_sup">All Supplier</option>
                        <option value="sup_pur_am">Supplier-Purchase Amount</option>
                        <!--<option value="sup_pur_prd">Supplier-Purchase Product</option>-->
                        <option value="pur_by">All Purchase By</option>
                        <option value="pur_by_am">Purchase By-Purchase Amount</option>
                       <!-- <option value="pur_by_prd">Purchase By-Purchase Product</option>-->
                       <!-- <option value="pur_cat_all">All Category</option>-->
                        <option value="pur_cat">Category</option>
                        <option value="item">Item</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none">
                    <div id="pur_one_field">
                        <select class="search_select_drop" id="filter_sub" style="width: 150px">
                            <option value="">Loading..</option>
                        </select>
                    </div>
                    <div id="pur_multi_field" style="display: none;margin:0 4px;">
                    </div>
                </td>
                <td> <input type="button" onclick="pur_summary_report()" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
    </div>
        <div class="pull-right" id="f_total"></div>
        <div id="message_show_box"><?php show_msg();?></div>
</div>
        <div id="pur_summary_report" class="col-sm-12 small_image"></div>
<?php
?>
