<?php
    $pbStatus=$db->modulePermission(101,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div class="col-sm-12">
    <div class="col-sm-9">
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
                    <select class="search_select_drop" id="filter_by" onchange="purchase_summery_type_change()">
                        <option value="all_sup">All Supplier</option>
                        <option value="sup_pur_am">Supplier</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none;margin:0 3px;">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop">
                            <option value="">Loading..</option>
                        </select>
                    </div>
                </td>
				<td>&nbsp;&nbsp; Export &nbsp; </td>
                <td><?php $erp->reportDownloadButton();?><br></td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <label>Skip 0 <input id="skip_ziro" checked="checked" type="checkbox" value="1"> </label>
                    </td>
                <td> <input type="button" onclick="accounts_payable()" class="btn btn-success" value="Search"></td>
            </tr>
        </table>
    </div>
    <div class="col-sm-3" id="f_total"></div>
    <div id="message_show_box"><?php show_msg();?></div>
    <div id="accounts_payable" class="col-sm-12 small_image"></div>
</div>
<?php
?>
