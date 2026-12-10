<?php
    $pbStatus=$db->modulePermission(92,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>

    <div class="col-sm-10">
        <table>
            <tr>
                <td>Branch &nbsp;</td>
                <td>
                    <?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width100 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch');?>
                </td>
                <td>
                    &nbsp; Search by &nbsp;
                </td>
                <td>
                    <select class="search_select_drop" id="filter_by" onchange="purchase_summery_type_change()" style="margin:0 3px;">
                        <option value="all_customer">All Customer</option>
                        <option value="salse_by_cus">Customer</option>
                        <option value="all_salse">All Salespersons</option>
                        <option value="sales_persons">Salespersons</option>
                        <option value="cus_cat">Customer Category</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none;margin:0 3px;">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop" style="width:260px;">
                            <option value="">Loading..</option>
                        </select>
                    </div>
                </td>
                <td>&nbsp;&nbsp; Export &nbsp;</td>
                <td><?php $erp->reportDownloadButton();?><br></td>
                <td>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <label>Skip 0 <input id="skip_ziro" checked="checked" type="checkbox" value="1"> </label>
                </td>
                <td> <input type="button" onclick="accounts_receivable()" class="btn btn-success" value="Search" style="margin:0 3px;"></td>
            </tr>
        </table>
    </div>
    <div id="f_total"></div>

<div id="message_show_box"><?php show_msg();?></div>
<div id="accounts_receivable" class="col-sm-12 small_image"></div>