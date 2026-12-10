<?php
    //    if($db->checkRole(31)==false){$general->redirect(URL,array(52,'Purchase edit.'));}
    $purID=intval($_GET['draft_no']);
    $pur=$db->get_rowData($general->table(45),'purID',$purID);
    if(empty($pur)){SetMessage(array(63,'purchase draft'));$error=__LINE__;}
    if(!isset($error)){
        //        $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    ?>
    <div id="message_show_box"><?=show_msg()?></div>
    <div id="draft_no" style="display: none;"><?=$pur['purID']?></div>
    <?php show_msg();?>
    <div class="purchase_page">

        <table class="purchase_table">
            <tr>
                <td class="al_right">Branch :</td>
                <td><select id="branch" class="purchase_select_box search_select_drop"><option value="<?=$pur['bID']?>"><?=$erp->branchNameByID($pur['bID'])?></option></select></td>
				<td class="al_right">Order Date :</td>
                <td><input type="text" id="order_date" class="purchase_text_box datepicker" value="<?=$general->make_date($pur['orderDate'],'d')?>"></td>
                <td class="al_right">Received Date :</td>
                <td><input type="text" id="received_date" class="purchase_text_box datepicker" value="<?=$general->make_date($pur['receiveDate'],'d')?>"></td>
				<td class="al_right">Sup INV no :</td>
                <td><input type="text" id="sup_inv_no" class="purchase_text_box isnum purchase_uppercase" value="<?=$pur['supInvNo']?>"></td>
				
                


            </tr>
            <tr>
                
               <td class="al_right">Supplier :</td>
                <td colspan="3">
                    <select class="purchase_select_box search_select_drop" style="width:406px;" id="supplier_id"  onchange="purchaseSupplierChange(this.value)">
                        <option value="">Select Supplier </option>
                        <?php
                            $suplliers = $db->selectAll($general->table(6),'where bID='.$pur['bID'].' and IsActive=1 order by supCompanyName');
                            foreach($suplliers as $s){
                            ?>
                            <option value="<?=$s['supID']?>" <?=$general->selected($pur['supID'],$s['supID'])?>><?=$s['supCompanyName']?></option>
                            <?php
                            }
                        ?>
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
                    <?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"');?>
                </td>
                <td class="al_right">Category :</td>
                <td>
                <?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"');?>
                <td class="al_right">Product Name:</td>
                <td colspan="3">
                    <select style="width: 100%;" id="c_i_code" class="search_select_drop"><option value="">Select product</option></select>
                </td>
            </tr>
            <tr>

                <td class="al_right">Product Qty :</td>
                <td><input type="text" <?=NUMERIC_INPUT?> id="c_inv_qnt" class="purchase_text_min" value="">
                    <input type="hidden" id="c_free_qnt" value="0">
                </td>
                <td class="al_right">Unit Price :</td>
                <td><input type="text" <?=NUMERIC_INPUT?> id="c_inv_prc" class="purchase_text_min" value=""></td>
                <td class="al_right">Amount :</td>
                <td><input type="text" id="c_inv_t_amount" class="purchase_text" value="" disabled="disabled"></td>
                <td class="al_right">Pay. Terms :</td>
                <td><input type="text" class="purchase_text_box" value="<?=$pur['payTerms']?>" id="pay_terms"/></td>
				
				
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="4">
                    <div class="purchase_btn_area">
                        <input type="button" value="Add to list" id="item_set_btn" class="purchase_btn" onclick="set_purchase()">
                    </div>
                </td>
            </tr>
        </table>
        <!--
        <table class="purchase_table">
        <tr>
        <td class="al_right">Date :</td>
        <td><input type="text" class="purchase_text_box cdatepicker" value="" disabled="disabled"/></td>
        <td class="al_right">Order Date :</td>
        <td><input type="text" id="order_date" class="purchase_text_box datepicker" value="<?=$general->make_date($pur['orderDate'],'d')?>"></td>
        <td class="al_right">Invoice No :</td>
        <td><input type="text" id="invoice_no" class="purchase_text_box isnum purchase_uppercase" value="<?=$pur['invoiceNumber']?>"></td>
        <td class="al_right">Received Date :</td>
        <td><input type="text" id="received_date" class="purchase_text_box datepicker" value="<?=$general->make_date($pur['receiveDate'],'d')?>"></td>
        </tr>
        <tr>
        <td class="al_right">Supplier :</td>
        <td>
        <select class="purchase_select_box" id="supplier_id">
        <option value="">Select Supplier </option>
        <?php
            $suplliers = $db->selectAll($general->table(6),'where IsActive=1 order by supCompanyName');
            foreach($suplliers as $s){
            ?>
            <option value="<?=$s['supID']?>" <?=$general->selected($pur['supID'],$s['supID'])?>><?=$s['supCompanyName']?></option>
            <?php
            }
        ?>
        </select>
        </td>
        <td class="al_right">Branch :</td>

        <td colspan="2">
        <input type="text" disabled="disabled" value="<?=$erp->branchNameByID($pur['bID'])?>">
        </td><td>
        <select class="purchase_select_box" id="branch">
        <option value="">Select Branch </option>
        <?php
            $branchs = $db->selectAll($general->table(39),'where IsActive=1 order by bName asc');
            foreach($branchs as $b){
            ?>
            <option value="<?=$b['bID']?>" <?=$general->selected($pur['bID'],$b['bID'])?>><?=$b['bName']?></option>
            <?php
            }
        ?>
        </select>
        </td>   

        </tr>
        <tr>
        <td class="al_right">Brand :</td>
        <td>
        <?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box','',' onchange="product_brand_cat_change()"');?>
        </td>
        <td class="al_right">Category :</td>
        <td>
        <?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_text purchase_select_box','',' onchange="product_brand_cat_change()"');?>
        <td class="al_right">Item Name :</td>
        <td colspan="3">
        <select id="c_i_code" class="purchase_select_box">
        <option value="">Select product</option>
        </select>
        </td>
        </tr>
        <tr>
        <td class="al_right">Invoice Qty :</td>
        <td><input type="number" <?=NUMERIC_INPUT?> id="c_inv_qnt" class="purchase_text_min" value="">
        <input type="hidden" id="c_free_qnt" value="0">
        </td>
        <td class="al_right">Unit Price :</td>
        <td><input type="number" <?=NUMERIC_INPUT?> id="c_inv_prc" class="purchase_text_min" value=""></td>
        <td class="al_right">Amount :</td>
        <td> <input type="text" id="c_inv_t_amount" class="purchase_text" value="" disabled="disabled"></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        </tr>
        <tr>
        <td colspan="4"></td>
        <td colspan="4">
        <div class="purchase_btn_area">
        <input type="button" value="Add to list" id="item_set_btn" class="purchase_btn" onclick="set_purchase()">
        &nbsp;
        <input type="reset" value="Reset" id="" class="purchase_btn" onclick="">

        </div>
        </td>
        </tr>
        </table>

        -->
        <div class="purchase_table_report_body">
            <table class="purchase_table_report table-hover only_show">
                <thead>
                    <tr>
                        <th style="widtd:30px;">SN</th>
                        <th>Item Name</th>
                        <th style="widtd:100px;">Brand</th>
                        <th style="widtd:100px;">Category</th>
                        <th style="widtd:80px;">Invoice QTY</th>
                        <th style="widtd:100px;">Unit price</th>
                        <th style="widtd:100px;">Amount</th>
                        <th style="widtd:50px;">X</th>
                    </tr>
                </thead>

                <tbody id="pr_dt_sh">
                    <?php
                        $pDetails=$db->selectAll($general->table(107),'where purID='.$purID.' order by pdID asc');
                        $i=1;
                        foreach($pDetails as $pd){
                        ?>
                        <tr id="p_inv_ed<?=$i?>">
                            <td>
                                <span class="pur_tr_sl"><?=$i?></span>
                                <div style="display: none;">
                                    <input type="hidden" class="p_inv_p_pid" value="<?=$pd['pID']?>">
                                </div>
                            </td>
                            <td><?=$pd['pName']?></td>
                            <td><?=$pd['brTitle']?></td>
                            <td><?=$pd['pcTitle']?></td>
                            <td <?=NUMERIC_INPUT?> contenteditable="true" class="p_inv_qty"><?=$pd['invoiceQuantity']?></td>
                            <td <?=NUMERIC_INPUT?> contenteditable="true" class="p_inv_price"><?=$pd['unitPrice']?></td>
                            <td class="p_inv_total"><?=$pd['amount']?></td>
                            <td><a href="javascript:void()" onclick="remove_row_by_id('p_inv_ed<?=$i?>');final_total_count('')">X</a></td>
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
                    <td><textarea id="pur_remarks" name="" value="" class="textarea_box"><?=$pur['remarks']?></textarea></td>
                </tr>
            </table>
        </div>
        <div class="purchase_bottom_area_right">
            <table class="purchase_bottom_right_table">
                <tr>
                    <td>Bill total :</td>
                    <td> <input type="text" value="<?=$pur['grandTotal']?>" id="fn_total" class="invoice_total" disabled="disabled"></td>
                </tr>
                <tr>
                    <td>Discount  :</td>
                    <td> <input type="text" value="<?=$pur['discount']?>" id="fn_discount" class="discount"></td>
                </tr>
                <tr>
                    <td>Net Payable :</td>
                    <td> <input type="text" value="<?=$pur['payableAmount']?>" id="fn_payable" class="" disabled="disabled"></td>
                </tr>
                <tr>
                    <td></td>
                    <td> 
                        <input type="button" value="Submit" id="invoice_draft_btn" onclick="invoice_submit('draft')" class="purchase_btn purchase_btn_widtd">
                        &nbsp;
                        <span <?php if(!in_array($pur['bID'],$canPost)){?> style="display: none;"<?php } ?> class="sale_post_inv"><input type="button" value="Post" id="invoice_submit_btn" onclick="invoice_submit('main')" class="purchase_btn purchase_btn_widtd"></span>
                    </td>
                </tr>
            </table>
        </div>
    </div>  
    <?php
    }
    show_msg();
?>