<?php
    $pbStatus=$db->modulePermission(95,'bID');
    $data = array($pUrl=>$rModule['cmTitle'],1=>'New Requisition');$general->breadcrumb($data);

?>
<div id="message_show_box"></div>
<div id="draft_no" style="display: none;">none</div>
<div class="purchase_page">
    <table class="purchase_table">
        <tr>

            <td class="al_right">Branch :</td>
            <td><?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'purchase_select_box search_select_drop','','onchange="purchase_branch_change()"');?></td>
            <td class="al_right">Supplier :</td>
            <td>
                <script type="text/javascript">$(document).ready(function(){purchase_branch_change()});</script>
                <select class="purchase_select_box search_select_drop" id="supplier_id" onchange="purchaseSupplierChange(this.value)">
                    <option value="">Select Supplier </option>
                </select>
            </td>
            <td class="al_right">Contact person :</td>
            <td> <input type="text" id="sup_cnt_person" class="purchase_text_box" value="" disabled="disabled"></td>
            <td class="al_right">Address :</td>
            <td> <input type="text" id="sup_c_address" class="purchase_text_box" value="" disabled></td>
        </tr>
        <tr>
            <td class="al_right">Requisition Date :</td>
            <td> <input class="purchase_text_box cdatepicker" id="requisition_date" type="text" value=""></td>
            <td class="al_right">Requisition ID :</td>
            <td> <input class="purchase_text_box" id="requisition_id" type="text" value=""></td>
            <td class="al_right">&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td class="al_right">Brand :</td>
            <td>
                <?php
                    $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="product_brand_cat_change()"');
                ?>
            </td>
            <td class="al_right">Category :</td>
            <td>
            <?php
                $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="product_brand_cat_change()"');
            ?>
            <td class="al_right">Item Name :</td>
            <td>
                <select id="c_i_code" class="purchase_select_box search_select_drop">
                    <option value="">Select product</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="al_right">Qty :</td>
            <td> <input type="text" <?=NUMERIC_INPUT?> class="purchase_text_min" id="sell_inv_qty" value=""></td>
            <td class="al_right">Unit Price :</td>
            <td> <input type="text" class="purchase_text_min" value="" id="sell_unit_prc"></td>
            <td class="al_right">Amount :</td>
            <td> <input type="text" value="0.00" id="sell_t_amount" disabled class="purchase_text"></td>
            <td colspan="2">
                <div class="purchase_btn_area">
                    <input type="button" onclick="set_sell_product('free');" id="item_set_btn" class="purchase_btn" value="Add to list">
                    &nbsp;
                    <input type="reset" value="Reset" id="" class="purchase_btn" onclick="">
                </div>
            </td>
        </tr>
        <tr>
        </tr>
    </table>

    <div class="purchase_table_report_body">
        <table class="purchase_table_report table-hover only_show">
            <tr>
                <th style="width: 3%;">SN</th>
                <th>Item Name</th>
                <th style="width: 15%;">Brand</th>
                <th style="width: 15%;">Category</th>
                <th style="width: 8%;">Unit price</th>
                <th style="width: 9%;"><span title="Invoice Quantity">Invoice QTY</span></th>
                <th style="width: 8%;">Amount</th>
                <th style="width: 3%;">X</th>
            </tr>
            <tbody id="sell_details_list">

            </tbody>
        </table>
    </div>
</div>
<div class="purchase_bottom_area">
    <div class="purchase_bottom_area_left">
        <table>
            <tr>
                <td>Remarks :</td>
            </tr>
            <tr>
                <td><textarea id="sale_remarks" name="" value="" class="textarea_box"></textarea></td>
            </tr>
        </table>
    </div>
    <div class="purchase_bottom_area_right">
        <table class="purchase_bottom_right_table">
            <tbody>
                <tr>
                    <td>Bill Amount:</td>
                    <td>
                        <input type="text" class="invoice_total" id="sell_f_b_amount" value="" disabled>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <input type="button" value="Post" id="invoice_submit_btn" onclick="requisition_submit()" class="purchase_btn purchase_btn_widtd">
                    </td>
                </tr>
            </tbody>

        </table>

    </div>
</div>
<?php
    //    }
?>