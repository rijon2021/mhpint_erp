<?php
    $sID= $_GET['draft_no'];
    $s=$db->get_rowData($general->table(47),'sID',$sID);
    if(empty($s)){SetMessage(array(63,'sale draft edit request'));$error=__LINE__;}
    if(!isset($error)){
        $sID=$s['sID'];
        $cus=$erp->customerInfoByID($s['cID']);
        $tS=$db->fetchQuery("select count(dspsID) as t from ".$general->table(63)." where sID=".$sID);
        $tS=$tS[0]['t'];
    ?>
    <div id="message_show_box"><?=show_msg()?></div>
    <div id="draft_no" style="display: none;"><?=$sID?></div>
    <form action="?<?=MODULE_URL?>=sale_invoice_list" method="POST" id="form_auto_submit" onsubmit="return onlySubmitJavascriptNeed()">
        <div class="purchase_page">
            <table class="purchase_table">
                <tr>
                    <td class="al_right">Branch :</td><td><?php $erp->dropdownBranch('sale_branch',$pbStatus,$s['bID'],'purchase_select_box search_select_drop','','onchange="sale_branch_change()"','n');?></td>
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
                        <select id="cus_i_code" style="width: 412px;" class="purchase_select_box search_select_drop" onchange="sale_customer_change()">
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
                        <input type="text" id="invoice_to" value="<?=($s['sInvTo']=='')?$cus['cCompanyName']:$s['sInvTo']?>" style="width:419px; float: right;">
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Pay. Terms :</td>
                    <td><input type="text" class="purchase_text_box" value="<?=$s['payTerms']?>" id="pay_terms"/></td>
                    <td class="al_right">Contact person :</td>
                    <td> <input type="text" id="cus_ocnt_person" class="purchase_text_box" value="<?=($s['sChAddr']==0)?$customers[$s['cID']]['cContactPerson']:$s['sCusContPer']?>"></td>
                    <td class="al_right">Address :</td>
                    <td colspan="3"> <input type="text" id="cus_c_address" style="width:419px;float: right;" class="purchase_text_box" value="<?=($s['sChAddr']==0)?$customers[$s['cID']]['cAddress']:$s['sCusAddress']?>"></td>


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
                        <select id="c_i_code" class="purchase_select_box search_select_drop" style="width: 419px; float: right;">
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
                        </div>
                    </td>
                </tr>
                <tr>
                </tr>
            </table>

            <div class="purchase_table_report_body">
                <label><input type="checkbox" value="1" id="with_delivery" <?=($tS>0)?'checked':''?>>With Delivery</label>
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
                            $saleDetails=$db->selectAll($general->table(108),'where sID='.$s['sID'].' order by sdID asc');
                            $i=1;
                            foreach($saleDetails as $sd){
                                if($sd['sdID']!=''){
                                ?>
                                <tr id="sell_p_inv_ed<?=$sd['sdID']?>">
                                    <td>
                                        <span class="tr_sl_no"><?=$i?></span>
                                        <div style="display: none;">
                                            <input type="hidden" class="sell_p_pid" value="<?=$sd['pID']?>">
                                            <input type="hidden" class="sell_p_unique" value="<?=$sd['pID']?>">
                                        </div>
                                    </td>
                                    <td><a href="javascript:void()" class="sale_p_name" onclick="saleSetDelivery('<?=$sd['pID']?>','<?=$sd['pName']?>');"><?=$sd['pName']?></a></td>
                                    <td><?=$sd['brTitle']?></td>
                                    <td><?=$sd['pcTitle']?></td>
                                    <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_inv_qty amount_td"><?=$sd['quantity']?></td>
                                    <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_unt_prc amount_td"><?=$sd['unitPrice']?></td>
                                    <td class="sell_p_subtotal amount_td"><?=$sd['unitPrice']*$sd['quantity']?>.00</td>
                                    <td><a href="javascript:void()" onclick="remove_row_by_id('sell_p_inv_ed<?=$sd['sdID']?>');sell_final_count();">X</a></td>
                                </tr>
                                <?php
                                    $i++;
                                }
                            }
                        ?>
                    </tbody>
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
                        <td><input type="text" id="sell_f_com_amount" class="amount_td" <?=NUMERIC_INPUT?> value="<?=(float)$s['discount']?>"></td>
                    </tr>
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
                    <tr class="can_cash_pay" <?php if(!in_array($s['bID'],$canCashSale)){?> style="display: none;"<?php } ?>>
                        <td>Paid :</td>
                        <td><input type="text" <?=NUMERIC_INPUT?> value="<?=(float)$s['sPay']?>" id="sell_f_paid" class="discoun amount_td"></td>
                    </tr>
                    <tr class="can_cash_pay" <?php if(!in_array($s['bID'],$canCashSale)){?> style="display: none;"<?php } ?>>
                        <td>Due :</td>
                        <td><input type="text" value="<?=sprintf('%0.2f',$s['netAmount']-$s['sPay'])?>" id="sell_f_due" class="discount amount_td" disabled value=""></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td>
                            <input type="button" value="Submit" id="invoice_draft_btn" onclick="sell_invoice_submit('draft')" class="purchase_btn purchase_btn_widtd">
                            &nbsp;
                            <span <?php if(!in_array($s['bID'],$canPostSale)){?> style="display: none;"<?php } ?> class="sale_post_inv"><input type="button" value="Post" id="invoice_submit_btn" onclick="sell_invoice_submit('main')" class="purchase_btn purchase_btn_widtd"></span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div id="delivery_popup" class="login-popup" style="width: 40%;">
        <a href="javascript:void()" class="close" onclick="remove_popup()">Close</a>
        <h2 class="sub-header" id="delivery_title">Set Price</h2>
        <div id="dl_p_serials" class="col-lg-12 dl_p_serial">
            <div class="col-lg-12">
                <div class="col-lg-12">
                    <div id="cus_msg_show"></div>
                    <table>
                        <tr>
                            <td>Serial</td>
                            <td><input type="text" id="dl_p_serial_input"></td>
                        </tr>
                        <tr>
                            <td>PO</td>
                            <td><input type="text" id="dl_p_po_input"></td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td id="delivery_set_btn"></td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-12">
                    <table class="table table-bordered" id="al_serials">
                        <thead>
                            <tr>
                                <th>Serial</th>
                                <th>PO</th>
                                <th>X</th>
                            </tr>
                        </thead>
                        <?php
                            if($tS>0){
                                foreach($saleDetails as $p){
                                    $serials=$db->selectAll($general->table(63),'where sID='.$sID.' and pID='.$p['pID']);
                                    if(!empty($serials)){
                                    ?>
                                    <tbody class="serial_inputs" id="serial_inputs_<?=$p['pID']?>">
                                        <?php
                                            foreach($serials as $sr){
                                            ?>
                                            <tr class="delivery_serials" id="delivery_serials<?=$p['pID']?>_<?=$sr['dspsID']?>">
                                                <td contenteditable="true" class="delivery_serials_serial"><?=$sr['srlNo']?></td>
                                                <td contenteditable="true" class="delivery_serials_po"><?=$sr['pO']?></td>
                                                <td>
                                                    <a style="color:red;" onclick="remove_row_by_id('delivery_serials<?=$p['pID']?>_<?=$sr['dspsID']?>')" href="javascript:void();">X</a>
                                                </td>
                                            </tr>
                                            <?php
                                            }
                                        ?>
                                    </tbody>
                                    <?php
                                    }
                                }
                            }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    else{show_msg();}
?>