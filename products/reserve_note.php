<?php
    $pbStatus=$db->modulePermission(61,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
?>
<div id="message_show_box"><?=show_msg()?></div>
<?php show_msg();?>
<div class="purchase_page">
    <table class="purchase_table">
        <tr>
            <td class="al_right">Date :</td>
            <td> <input type="text" id="trf_date" class="purchase_text_box cdatepicker" value=""></td>
            <td class="al_right">Require Date :</td>
            <td> <input type="text" id="trf_rq_date" class="purchase_text_box cdatepicker" value=""></td>
            <td class="al_right">From</td>
            <td><?php $erp->dropdownBranch('rsv_from_branch',$pbStatus,USER_BID,'purchase_select_box search_select_drop','','','n'); ?></td>
            <td class="al_right">To</td>
            <td><select class="purchase_select_box search_select_drop"><option value="">RSV</option></select></td>
        </tr>
        <tr>
            <td class="al_right">Brand :</td>
            <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_select_box search_select_drop','',' onchange="product_brand_cat_change()"'); ?></td>
            <td class="al_right">Category :</td>
            <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_select_box search_select_drop','',' onchange="product_brand_cat_change()"'); ?></td>
            <td class="al_right">Item Name :</td>
            <td>
                <select id="c_i_code" class="purchase_select_box search_select_drop">
                    <option value="">Select product</option>
                </select>
            </td>
            <td class="al_right">Transfer Quantity:</td>
            <td><input type="number" <?=NUMERIC_INPUT?> id="rsv_qty" class="purchase_text_min" value=""></td>
        </tr>
        <tr>
            <td>Remarks : </td>
            
            <td colspan="4"><input type="text" id="rsv_remarks" value="" class="purchase_text_box" list="reserve_note_rem" data-auto="reserve_note_rem" style="width: 83.6%;"><span id="reserve_note_rem_data"></span></td>
            
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="7">&nbsp;</td>
            <td>
                <input type="button" value="Post" id="invoice_submit_btn" onclick="reserve_submit()" class="purchase_btn purchase_btn_widtd pull-right">
            </td>
        </tr>
    </table>
    <div class="purchase_bottom_area">
        <div class="purchase_bottom_area_right">
            <table class="purchase_bottom_right_table">
            </table>
        </div>
    </div>

</div>
