<?php
    $pbStatus=$db->modulePermission(58,'bID');
    $data = array($pUrl=>$rModule['cmTitle'],1=>'New Quotation');$general->breadcrumb($data);
    // if(isset($_GET['draft_no'])){
    //        include("sale_draft_edit.php");
    //    }
    //    else{
?>
<div id="message_show_box"></div>
<div id="draft_no" style="display: none;">none</div>
<div class="purchase_page">
    <table class="purchase_table">
        <tr>
            <td class="al_right">Branch :</td>
            <td>
                <?php $erp->dropdownBranch('sale_branch',$pbStatus,USER_BID,'purchase_select_box search_select_drop','','onchange="sale_branch_change()"'); ?>
                <script type="text/javascript">$(document).ready(function(){sale_branch_change();});</script>
            </td>
			<td class="al_right">Delivery Date :</td>
            <td> <input class="purchase_text_box cdatepicker" id="sale_delivery_date" type="text" value=""></td>
            <td class="al_right">Expire  Date :</td>
            <td> <input class="purchase_text_box cdatepicker" id="sale_exp_date" type="text" value=""></td><!--
            <td class="al_right">Quotation ID :</td>
            <td> <input class="purchase_text_box" id="sale_quotation_id" type="text" value=""></td>-->
            <td class="al_right">Pay. Terms :</td>
            <td><input type="text" class="purchase_text_box" value="" id="pay_terms" name="pay_terms" data-auto="sale_quotation_pterms" list="sale_quotation_pterms"/><span id="sale_quotation_pterms_data"></td>
            
			
            
        </tr>
        <tr>
            <td class="al_right">Customer :</td>
            <td colspan="3">
                <select id="cus_i_code" class="purchase_select_box search_select_drop" style="width:417px;" onchange="sale_customer_change()">
                    <option value="">Select customer</option>
                </select>
            </td>
            <td class="al_right">Contact person :</td>
            <td> <input type="text" id="cus_ocnt_person" class="purchase_text_box" value="" disabled="disabled"></td>
            <td class="al_right">Address :</td>
            <td> <input type="text" id="cus_c_address" class="purchase_text_box" value="" disabled></td>
            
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
            <td colspan="3">
                <select style="width: 100%;" id="c_i_code" class="search_select_drop">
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
            <td> <input type="text" value="" id="sell_t_amount" disabled class="purchase_text"></td>
            <td colspan="2">
                <div class="purchase_btn_area">
                    <input type="button" onclick="set_sell_product();" id="item_set_btn" class="purchase_btn" value="Add to list">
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
                    <td>Commision Amount :</td>
                    <td><input type="text" id="sell_f_com_amount" class="discount" value="">
                    </td>
                </tr>
                <tr>
                    <td>Grand Total :</td>
                    <td><input type="text" id="sell_f_net_sell" class="discount" disabled value="">
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <input type="button" value="Post" id="invoice_submit_btn" onclick="sell_quotation_submit()" class="purchase_btn purchase_btn_widtd">
                    </td>
                </tr>
            </tbody>

        </table>

    </div>
</div>
<?php
    //    }
?>