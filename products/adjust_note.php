<?php
    $data = array($pUrl=>$rModule['cmTitle'],1=>'New note');$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(60,'bID');
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
?>
<div id="message_show_box"><?=show_msg()?></div>
<form action="?<?=MODULE_URL?>=adjust_list" method="POST" id="form_auto_submit" onsubmit="return onlySubmitJavascriptNeed()">
    <div class="purchase_page">
        <table class="purchase_table">
            <tr>
                <td class="al_right">Date :</td>
                <td><input type="text" id="adj_date" value="" class="purchase_text_box cdatepicker"></td>

                <td class="al_right">Branch :</td>
                <td>
                    <?php $erp->dropdownBranch('adj_branch',$pbStatus,USER_BID,'purchase_select_box search_select_drop','','','n');?>
                </td>
                <td class="al_right">Adjust mode</td>
                <td>
                    <select id="adj_mode" class="purchase_select_box search_select_drop">
                        <option value="<?=PRODUCT_STOCK_IN?>">Stock in</option>
                        <option value="<?=PRODUCT_STOCK_OUT?>">Stock out</option>
                    </select>
                </td>
                <!--<td>Ref ID</td>
                <td><input type="text" id="adj_ref" value="" class="purchase_text_box"></td>-->
            </tr>
            <tr>
                <td class="al_right">Brand :</td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','','  onchange="dropDownBrandChange('."'cat_change'".')"');?></td>
                <td class="al_right">Category :</td>
                <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"');?></td>
                <td class="al_right">Item Name :</td>
                <td colspan="3">
                    <select id="c_i_code" style="width: 100%;" class="search_select_drop"><option value="">Select product</option></select>
                </td>

            </tr>
            <tr>
                <td>Remarks</td>
                <td colspan="5"><input type="text" style="width: 89%;" id="item_remarks" data-auto="pro_trn_remarks" list="pro_trn_remarks"><span id="pro_trn_remarks_data"></span></td> 
               <!-- <td colspan="3"><input type="text" style="width: 89%;" id="adj_remarks"  data-auto="pro_trn_remarks" list="pro_trn_remarks"><span id="pro_trn_remarks_data"></span></td>-->        
                <td class="al_right">Qty :</td>
                <td> <input type="text" <?=NUMERIC_INPUT?> class="purchase_text_min" id="adj_qty" value=""></td>
                <td colspan="2" style="width: 450px">&nbsp;</td>
                <td colspan="2">
                    <div class="purchase_btn_area" style="margin-right: 8px;">
                        <input type="button" onclick="set_adjust_note();" id="item_set_btn" name="item_set_btn" class="purchase_btn" value="Add to list" style="float: right;">
                    </div>
                </td>
            </tr>
            <tr>
            </tr>
        </table>
    </div>
    <div class="purchase_table_report_body">
        <table class="purchase_table_report table-hover only_show">
            <tr>
                <th style="width: 3%;">SN</th>
                <th>Product Name</th>
                <th style="width: 15%;">Brand</th>
                <th style="width: 15%;">Category</th>
                <th style="width: 8%;">Stock in</th>
                <th style="width: 8%;">Stock out</th>
                <th style="width: 3%;">X</th>
            </tr>
            <tbody id="adjust_note_list"></tbody>
        </table>
    </div>
    <div style="display: none;">
        <input type="submit" value="wait" name="s" id="form_auto_submit_btn">
    </div>
</form>

<div class="purchase_bottom_area">
    <div class="purchase_bottom_area_right">
        <table class="purchase_bottom_right_table">
            <tbody>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <input type="button" value="Post" id="invoice_submit_btn" onclick="adjust_submit()" class="purchase_btn purchase_btn_widtd">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>