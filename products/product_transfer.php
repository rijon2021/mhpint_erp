<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $fStatus = $db->permission(35,'bID');
    $tStatus = $db->permission(36,'bID');
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
    if(isset($_GET['edit'])){
        include 'product_transfer_edit.php';
    }
    else{
    ?>
    <div id="message_show_box"><?php show_msg();?></div>
    <div class="purchase_page">
        <table class="purchase_table">
            <tr>
                <td class="al_right">Transfer Date :</td>
                <td> <input type="text" id="trf_date" class="purchase_text_box cdatepicker" value=""></td>
                <td class="al_right">From</td>
                <td><?php $erp->dropdownBranch('trf_from_branch',$fStatus,USER_BID,'purchase_select_box search_select_drop','',' onchange="transferProductStock()"','Select Branch');?> </td>
                <td class="al_right">To</td>
                <td><?php $erp->dropdownBranch('trf_to_branch',$tStatus,USER_BID,'purchase_select_box search_select_drop','',' onchange="transferProductStock()"','Select Branch');?> </td>
                <td>From Stock</td>
                <td><input style="width: 60px;" type="text" value=".." id="fStock" disabled="disabled"></td>
                <td>To Stock</td>
                <td><input style="width: 60px;" type="text" value=".." id="tStock" disabled="disabled"></td>
            </tr>
            <tr>
                <td class="al_right">Brand :</td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_select_box search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"'); ?></td>
                <td class="al_right">Category :</td>
                <td>
                <?php
                    $db->dropdownInput(7,'c_cate','pcID','pcTitle','','purchase_select_box search_select_drop','',' onchange="dropDownCategoryChange()"');
                ?>
                <td class="al_right">Item Name :</td>
                <td colspan="5">
                    <select id="c_i_code" style="width: 100%" onchange="transferProductStock()" class="search_select_drop">
                        <option value="">Select product</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="al_right">Transfer Quantity:</td>
                <td><input type="text" <?=NUMERIC_INPUT?> id="trf_qty" class="purchase_text_min" value=""></td>
                <td>Remarks</td>
                <td colspan="5"><input type="text" style="width: 90%;" id="item_remarks" data-auto="pro_trn_remarks" list="pro_trn_remarks"><span id="pro_trn_remarks_data"></span></td>
                
                <td>
                    <div class="purchase_btn_area pull-right">
                        <input type="button" value="Add to list" id="item_set_btn" class="purchase_btn pull-right" onclick="transfer_set()">
                    </div>
                </td>
            </tr>
        </table>
        <script type="text/javascript">
        //it's for check product current stock in each stock
            var waitTowSec=0;
            $(document).ready(function(){
                $('#c_i_code').bind("DOMSubtreeModified",function(){
                    if(waitTowSec==0){
                        checkForWait();
                    }
                });
            });
            var checkForWait=function(){
                if(waitTowSec==1){
                    waitTowSec=0;
                    transferProductStock();
                }
                else {
                    waitTowSec=1;
                    setTimeout(checkForWait, 3000); // check again in a second
                }
            }

        </script>

        <div class="purchase_table_report_body">
            <table class="purchase_table_report table-hover only_show">
                <thead>
                    <tr>
                        <th style="width:30px;">SN</th>
                        <th>Item Name</th>
                        <th style="width:100px;">Brand</th>
                        <th style="width:100px;">Category</th>
                        <th style="width:300px;">Remarks</th>
                        <th style="width:80px;">Item Quantity</th>
                        <th style="width:30px;">X</th>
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
                        <textarea id="trf_remarks" name="" value="" class="textarea_box"></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <div class="purchase_bottom_area_right">
            <table class="purchase_bottom_right_table">
                <tr>
                    <td>&nbsp;</td>
                    <td> <input type="button" value="Post" id="invoice_submit_btn" onclick="transfer_submit()" class="purchase_btn purchase_btn_width"></td>
                </tr>
            </table>
        </div>
    </div>
    <?php
    }
?>