<?php
    $pbStatus = $db->permission(18,'bID');
    $canCashSale = $db->permission(33,'bID');
    $canPostSale = $db->permission(49,'bID');
    //var_dump($pbStatus);
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
    $data = array($pUrl=>$rModule['cmTitle'],1=>'New sale');$general->breadcrumb($data);
?>
<script type="text/javascript">
    var cashBr=new Array;<?php $i=0; foreach($canCashSale as $cc){echo 'cashBr['.$cc.']='.$cc.';';} ?>
    var postBr=new Array;<?php $i=0; foreach($canPostSale as $cc){echo 'postBr['.$cc.']='.$cc.';';} ?>
</script>
<?php
    if(isset($_GET['draft_no'])){include("sale_draft_edit.php");}
    else{
    ?>
    <script type="text/javascript">$(document).ready(function(){sale_branch_change();});</script>
    <div id="message_show_box"><?=show_msg()?></div>
    <div id="draft_no" style="display: none;">none</div>
    <form action="?<?=MODULE_URL?>=sale_invoice_list" method="POST" id="form_auto_submit" onsubmit="return onlySubmitJavascriptNeed()">
        <div class="purchase_page">
            <table class="purchase_table">
                <tr>
                    <td class="al_right">Branch :</td>
                    <td><?php $erp->dropdownBranch('sale_branch',$pbStatus,'','purchase_select_box search_select_drop','','onchange="sale_branch_change()"','n');?></td>
                    <td class="al_right">Customer :</td>
                    <td>
                        <select id="cus_i_code" class="purchase_select_box search_select_drop" onchange="sale_customer_change()"><option value="">Select customer</option></select>
                    </td>
                    <td class="al_right">Contact person :</td>
                    <td><input type="text" id="cus_ocnt_person" name="cus_ocnt_person" class="purchase_text_box" value=""></td>
                    <td class="al_right">Address :</td>
                    <td><input type="text" id="cus_c_address" name="cus_c_address" class="purchase_text_box" value=""></td>
                </tr>
                <tr>
                    <td class="al_right">Invoice Date :</td>
                    <td><input type="text" id="sell_billing_date" name="sell_billing_date" value="" class="purchase_text_box cdatepicker"></td>
                    <td class="al_right">Delivery Date :</td>
                    <td><input type="text" id="sell_delivery_date" name="sell_delivery_date" value="" class="purchase_text_box cdatepicker"></td>

                    <td class="al_right">Ref ID :</td>
                    <td><input type="text" id="sell_ref_id" name="sell_ref_id" class="purchase_text_box" value=""></td>
                    <td class="al_right">Pay. Terms :</td>
                    <td><input type="text" class="purchase_text_box" value="" id="pay_terms" name="pay_terms"/></td>
                </tr>
                <tr>
                    <td class="al_right">Brand :</td>
                    <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"'); ?></td>
                    <td class="al_right">Category :</td>
                    <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"'); ?></td>
                    <td class="al_right">Item Name :</td>
                    <td colspan="3"><select id="c_i_code" style="width: 100%;" class="search_select_drop"><option value="">Select product</option></select></td>
                </tr>
                <tr>
                    <td class="al_right">Invoice Qty :</td>
                    <td> <input type="text" <?=NUMERIC_INPUT?> class="purchase_text_min" id="sell_inv_qty" name="sell_inv_qty" value=""></td>
                    <td class="al_right">Unit Price :</td>
                    <td> <input type="text" class="purchase_text_min" value="" id="sell_unit_prc" name="sell_unit_prc"></td>
                    <td class="al_right">Amount :</td>
                    <td> <input type="text" value="" id="sell_t_amount" name="sell_t_amount" disabled class="purchase_text"></td>
                    <td colspan="2">
                        <div class="purchase_btn_area">
                            <input type="button" onclick="set_sell_product();" id="item_set_btn" name="item_set_btn" class="purchase_btn" value="Add to list">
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
                        <th style="width: 9%;"><span title="Invoice Quantity">Invoice QTY</span></th>
                        <th style="width: 8%;">Unit price</th>
                        <th style="width: 8%;">Amount</th>
                        <th style="width: 3%;">X</th>
                    </tr>
                    <tbody id="sell_details_list"></tbody>
                </table>
            </div>
        </div>
        <div style="display: none;">
            <input type="submit" value="wait" name="s" id="form_auto_submit_btn">
        </div>
    </form>
    <div class="purchase_bottom_area">
        <div class="purchase_bottom_area_left">
            <table>
                <tr>
                    <td>Remarks :</td>
                </tr>
                <tr>
                    <td>
                        <textarea id="sale_remarks" name="" value="" class="textarea_box"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Previous Due :</td>
                </tr>
                <tr>
                    <td>
                        <input type="text" id="previous_due" class="purchase_text_box" value="">
                    </td>
                </tr>
            </table>
        </div>
        <div class="purchase_bottom_area_right">
            <table class="purchase_bottom_right_table">
                <tbody>
                    <tr>
                        <td>Total:</td>
                        <td>
                            <input type="text" class="invoice_total amount_td" id="sell_f_b_amount" value="" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td>Discount :</td>
                        <td><input type="text" id="sell_f_com_amount" class="amount_td" value="">
                        </td>
                    </tr>
                    <tr>
                        <td>Grand Total :</td>
                        <td><input type="text" id="sell_f_net_sell" class="amount_td" disabled value="">
                        </td>
                    </tr>
                    <tr>
                        <td>Vat</td>
                        <td>
                            <input type="text" id="sell_f_vatp" <?=NUMERIC_INPUT?> class="amount_td" value="0" style="width: 40px;">%
                            <input type="text" id="sell_f_vat" disabled class="pull-right amount_td" value="" style="width: 60px;">
                        </td>
                    </tr>
                    <tr>
                        <td>Tax</td>
                        <td>
                            <input type="text" id="sell_f_taxp" <?=NUMERIC_INPUT?> class="amount_td" value="0" style="width: 40px;">%
                            <input type="text" id="sell_f_tax" disabled class="pull-right amount_td" value="" style="width: 60px;">
                        </td>
                    </tr>
                    <tr style="display: none;">
                        <td>Net Payable :</td>
                        <td><input type="text" id="sell_f_payable" disabled class="amount_td"></td>
                    </tr>
                    <tr class="can_cash_pay" style="display: none;">
                        <td>Paid :</td>
                        <td><input type="text" <?=NUMERIC_INPUT?> id="sell_f_paid" class="discoun amount_td"></td>
                    </tr>
                    <tr class="can_cash_pay" style="display: none;">
                        <td>Due :</td>
                        <td><input type="text" id="sell_f_due" class="discount amount_td" disabled value=""></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td>
                            <input type="button" value="Submit" id="invoice_draft_btn" onclick="sell_invoice_submit('draft')" class="purchase_btn purchase_btn_widtd">
                            &nbsp;

                            <span style="display: none;" class="sale_post_inv"><input type="button" value="Post" id="invoice_submit_btn" onclick="sell_invoice_submit('main')" class="purchase_btn purchase_btn_widtd"></span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    }
?>