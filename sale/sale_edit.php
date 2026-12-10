<?php
    $eStatus=$db->modulePermission(54,'bID');
    $invoice_no= $_GET['sale'];
    $s=$db->get_rowData($general->table(30),'invoiceNumber',$invoice_no);
    if(empty($s)){SetMessage(63,'sale edit request');$error=__LINE__;}
    $sID=$s['sID'];
    if(!in_array($s['bID'],$eStatus)){$general->redirect(URL.'/'.MODULE_SALE_INVOICE_LIST,52,'This sale edit');}
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
    $cus=$erp->customerInfoByID($s['cID']);

    $data = array('javascript:void(1)'=>'sale report','javascript:void()'=>$invoice_no,1=>'Edit');$general->breadcrumb($data);
?>
<div id="message_show_box"><?=show_msg()?></div>
<div class="purchase_page">
    <table class="purchase_table" style="width:100%;">
        <tr>
            <td class="al_right">Branch :</td><td><input type="text" value="<?=$erp->brandNameByID($s['bID'])?>" disabled="disabled"></td>
            <td class="al_right">Invoice Date :</td>
            <td> <input type="text" id="sell_billing_date" value="<?=$general->make_date($s['billingDate'],'t')?>" class="purchase_text_box datepicker"></td>
            <td class="al_right">Delivery Date :</td>
            <td> <input type="text" id="sell_delivery_date" value="<?=$general->make_date($s['deliveryDate'],'t')?>" class="purchase_text_box datepicker"></td>
            <td class="al_right">Ref ID :</td>
            <td> <input type="text" id="sell_ref_id" class="purchase_text_box pull-right" value="<?=$s['refID']?>"></td>
        </tr>
        <tr>
            <td class="al_right">Customer :</td>
            <td colspan="3">
                <input type="hidden" id="sell_invoice_no" value="<?=$s['invoiceNumber']?>">
                <select id="cus_i_code" style="width: 424px;" onchange="sale_customer_change()" class="purchase_select_box search_select_drop">
                    <option value="">Select Customer</option>
                    <?php
                        $customers = $db->selectAll($general->table(22),'where bID='.$s['bID'].' and IsActive=1 order by cCompanyName asc');
                        $general->arrayIndexChange($customers,'cID');
                        if(!empty($customers)){
                        ?>
                        <?php
                            foreach($customers as $c){
                            ?>
                            <option value="<?=$c['cID']?>" <?=$general->selected($c['cID'],$s['cID'])?>><?=$c['cCompanyName']?></option>
                            <?php
                            }
                        }
                    ?>
                </select>
            </td>
            <td class="al_right">Invoice To :</td>
            <td colspan="3">
                <input type="text" value="<?=($s['sInvTo']=='')?$cus['cCompanyName']:$s['sInvTo']?>" id="invoice_to" style="width:419px; float: right;">
            </td>
        </tr>
        <tr>
            <td class="al_right">Pay. Terms :</td>
            <td><input type="text" class="purchase_text_box" value="<?=$s['payTerms']?>" id="pay_terms"/></td>
            <td class="al_right">TO Name  :</td>
            <td> <input type="text" id="cus_ocnt_person" class="purchase_text_box" value="<?=($s['sChAddr']==0)?$customers[$s['cID']]['cContactPerson']:$s['sCusContPer']?>"></td>
            <td class="al_right">Address :</td>
            <td colspan="3"> <input type="text" id="cus_c_address" class="purchase_text_box" style="width:419px;float: right;" value="<?=($s['sChAddr']==0)?$customers[$s['cID']]['cAddress']:$s['sCusAddress']?>"></td>
        </tr>
        <tr>
            <td class="al_right">Brand :</td>
            <td>
                <?php
                    $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"');
                ?>
            </td>
            <td class="al_right">Category :</td>
            <td>
            <?php
                $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"');
            ?>
            <td class="al_right">Product Name :</td>
            <td colspan="3">
                <select style="width: 100%;" id="c_i_code" class="search_select_drop">
                    <option value="">Select product</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="al_right">Product Qty :</td>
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
        <label><input type="checkbox" value="1" id="print_serial" <?=($s['sPrintSerial']==1)?'checked':''?>>Serial print with Invoice</label>
        <table class="purchase_table_report table-hover only_show">
            <tr>
                <th style="width: 3%;">SN</th>
                <th>Item Name</th>
                <th style="width: 15%;">Brand</th>
                <th style="width: 20%;">Category</th>
                <th style="width: 9%;">Product QTY</th>
                <th style="width: 8%;">Unit price</th>
                <th style="width: 8%;">Amount</th>
                <th style="width: 3%;">X</th>
            </tr>
            <tbody id="sell_details_list">
                <?php
                    $saleDetails=$db->selectAll($general->table(106),'where sID='.$s['sID']);
                    $i=1;
                    foreach($saleDetails as $sd){
                    ?>
                    <tr id="sell_p_inv_ed<?=$i?>">
                        <td>
                            <span class="tr_sl_no"><?=$i?></span>
                            <div style="display: none;"><input type="hidden" class="sell_p_pid" value="<?=$sd['pID']?>"></div>
                        </td>
                        <td><?=$sd['brTitle']?></td>
                        <td><?=$sd['pcTitle']?></td>
                        <td><?=$sd['pName']?></td>
                        <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_inv_qty"><?=$sd['quantity']?></td>
                        <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_unt_prc"><?=$sd['unitPrice']?></td>
                        <td class="sell_p_subtotal"><?=$sd['unitPrice']*$sd['quantity']?>.00</td>
                        <td><a href="javascript:void()" onclick="remove_row_by_id('sell_p_inv_ed<?=$i?>');sell_final_count();">X</a></td>
                    </tr>
                    <?php
                        $i++;
                    }
                ?>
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
                <td>
                    <textarea id="sale_remarks" value="<?=$s['remarks']?>" class="textarea_box"></textarea>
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
                        <input type="text" class="invoice_total amount_td" id="sell_f_b_amount" value="<?=(float)$s['total']?>" disabled>
                    </td>
                </tr>
               <tr>
                    <td>Discount :</td>
                    <td><input type="text" id="sell_f_com_amount" class="amount_td" <?=NUMERIC_INPUT?> value="<?=(float)$s['discountP']?>"></td>
                </tr>
                <!-- <tr>
                    <td>Discount:</td>
                    <td>
                        <input type="text" id="sell_f_com_amountP" <?=NUMERIC_INPUT?> class="amount_td" value="<?=(float)$s['discountP']?>" style="width: 40px;">%
                        <input type="text" id="sell_f_com_amount" disabled class="pull-right amount_td" value="<?=(float)$s['discount']?>" style="width: 60px;">
                    </td>
                </tr>-->
                <tr>
                    <td>Grand Total :</td>
                    <td><input type="text" id="sell_f_net_sell" class="amount_td" disabled value="<?=(float)$s['grandTotal']?>">
                    </td>
                </tr>
                <tr>
                    <td>Vat</td>
                    <td>
                        <input type="text" id="sell_f_vatp" <?=NUMERIC_INPUT?> class="amount_td" value="<?=(float)$s['vatP']?>" style="width: 40px;">%
                        <input type="text" id="sell_f_vat" disabled class="pull-right amount_td" value="<?=(float)$s['vat']?>" style="width: 60px;">
                    </td>
                </tr>
                <tr>
                    <td>Tax</td>
                    <td>
                        <input type="text" id="sell_f_taxp" <?=NUMERIC_INPUT?> class="amount_td" value="<?=(float)$s['taxP']?>" style="width: 40px;">%
                        <input type="text" id="sell_f_tax" disabled class="pull-right amount_td" value="<?=(float)$s['tax']?>" style="width: 60px;">
                    </td>
                </tr>

                <tr>
                    <td>Net Payable:</td>
                    <td><input type="text" id="sell_f_payable" class="amount_td" disabled value="<?=(float)$s['netAmount']?>"></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="button" onclick="sell_edit_invoice_submit('<?=$s['invoiceNumber']?>');" id="invoice_submit_btn" class="purchase_btn purchase_btn_widtd" value="Submit"></td>
                </tr>
            </tbody>

        </table>

    </div>
</div>