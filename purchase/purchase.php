<?php
    $pbStatus   = $db->permission(5,'bID');
    $canPost    = $db->permission(50,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
?><script type="text/javascript">var postBr=new Array;<?php $i=0; foreach($canPost as $cc){echo 'postBr['.$cc.']='.$cc.';';} ?></script><?php
    if(isset($_GET['draft_no'])){
        include("purchase_draft_edit.php");
    }
    else{
    ?>
    <div id="message_show_box"><?=show_msg()?></div>
    <div id="draft_no" style="display: none;">none</div>
    <script type="text/javascript">$(document).ready(function(){purchase_branch_change()});</script>
    <div style="display: none;">
        <a href="" target="_blank" id="print_invoice">Invoice Print</a>
    </div>
    <?php show_msg();?>
    <div class="purchase_page">
        <table class="purchase_table table">
            <tr>
                <td class="al_right">Branch :</td>
                <td><?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'purchase_select_box search_select_drop','','onchange="purchase_branch_change()"');?></td>
				<td class="al_right">Order Date :</td>
                <td><input type="text" id="order_date" class="purchase_text_box cdatepicker" value=""></td>
                <td class="al_right">Received Date :</td>
                <td><input type="text" id="received_date" class="purchase_text_box cdatepicker" value=""></td>
				<td class="al_right">Sup INV no :</td>
                <td><input type="text" id="sup_inv_no" class="purchase_text_box isnum purchase_uppercase" value=""></td>
                
                
            </tr>
            <tr>
                <td class="al_right">Supplier :</td>
                <td colspan="3">
                    <select class="purchase_select_box search_select_drop" style="width:415px;" id="supplier_id" onchange="purchaseSupplierChange(this.value)">
                        <option value="">Select Supplier </option>
                    </select>
                </td>
                <td class="al_right">Contact person :</td>
                <td><input id="sup_cnt_person" class="purchase_text_box" type="text" disabled="disabled" value=""></td>
                <td class="al_right">Address :</td>
                <td> <input type="text" id="sup_c_address" class="purchase_text" value="" disabled="disabled"></td>
                
            </tr>
            <tr>
                <td class="al_right">Brand :</td>
                <td>
                    <?php
                        $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"','Select Brand');
                    ?>
                </td>
                <td class="al_right">Category :</td>
                <td>
                <?php
                    $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"','Select Category');
                ?>
                <td class="al_right">Product Name:</td>
                <td colspan="3">
                    <select style="width: 100%;" id="c_i_code" class="search_select_drop">
                        <option value="">Select product</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="al_right">Product Qty :</td>
                <td>
                    <input type="text" <?=NUMERIC_INPUT?> id="c_inv_qnt" class="purchase_text_min" value="">
                </td>
                <td class="al_right">Unit Price :</td>
                <td><input type="text" <?=NUMERIC_INPUT?> id="c_inv_prc" class="purchase_text_min" value=""></td>
                <td class="al_right">Amount :</td>
                <td> <input type="text" id="c_inv_t_amount" class="purchase_text" value="" disabled="disabled"></td>
                <td>Invoice ID:</td>
                <td id="inv_no">Auto Generate</td>
            </tr>
            <tr>
                <td class="al_right">P.M. Day :</td>
                <td><input type="text" <?=NUMERIC_INPUT?> id="pm_date" value="0" class="purchase_text"></td>
				<td class="al_right">Pay. Terms :</td>
                <td><input type="text" class="purchase_text_box" value="" id="pay_terms" data-auto="purchase_pay_terms" list="purchase_pay_terms" name="pay_terms"/><span id="purchase_pay_terms_data"></span></td>
				
                <td colspan="2"></td>
                <td colspan="4">
                    <div class="purchase_btn_area">
                        <input type="button" value="Add to list" id="item_set_btn" class="purchase_btn" onclick="set_purchase()">
                    </div>
                </td>
            </tr>
        </table>
        <div class="purchase_table_report_body">
            <table class="purchase_table_report table-hover only_show">
                <thead>
                    <tr>
                        <th style="width:30px;">SN</th>
                        <th>Item Name</th>
                        <th style="width:100px;">Brand</th>
                        <th style="width:100px;">Category</th>
                        <th style="width:80px;">Invoice QTY</th>
                        <th style="width:100px;">Unit price</th>
                        <th style="width:100px;">Amount</th>
                        <th style="width:50px;">X</th>
                    </tr>
                </thead>
                <tbody id="pr_dt_sh"></tbody>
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
                        <textarea id="pur_remarks" name="" value="" class="textarea_box"></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <div class="purchase_bottom_area_right">
            <table class="purchase_bottom_right_table">
                <tr>
                    <td>Bill Total :</td>
                    <td> <input type="text" value="0" id="fn_total" class="invoice_total" disabled="disabled"></td>
                </tr>
                <tr>
                    <td>Discount  :</td>
                    <td> <input type="text" value="0" id="fn_discount" class="discount"></td>
                </tr>
                <tr>
                    <td>Grand Total :</td>
                    <td> <input type="text" value="0" id="fn_payable" class="" disabled="disabled"></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td> 
                    <div id="sub_btns">
                        <input type="button" value="Submit" id="invoice_draft_btn" onclick="invoice_submit('draft')" class="purchase_btn purchase_btn_widtd">
                        &nbsp;
                        <span style="display: none;" class="sale_post_inv"><input type="button" value="Post" id="invoice_submit_btn" onclick="invoice_submit('main')" class="purchase_btn purchase_btn_widtd"></span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <?php
    }
?>