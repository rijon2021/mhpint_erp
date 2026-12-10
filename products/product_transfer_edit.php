<?php
    $eStatus=$db->permission(52,'bID');
    $voucherID=$_GET['edit'];
    $ptr=$db->get_rowData($general->table(42),'voucherID',$voucherID);
    if(empty($ptr)){$general->redirect(MODULE_TRANSFER_LIST,37,'Transfer note');}
    elseif(!in_array($ptr['ptrFbID'],$eStatus)){$general->redirect(MODULE_TRANSFER_LIST,59,'This Transfer note');}
?>
<div id="message_show_box"><?php show_msg();?></div>
<div class="purchase_page">
    <table class="purchase_table">
        <tr>
            <td class="al_right">Transfer Date :</td>
            <td> <input type="text" id="trf_date" class="purchase_text_box cdatepicker" value=""></td>
            <td class="al_right">From</td>
            <td><?php $erp->dropdownBranch('trf_from_branch',$fStatus,$ptr['ptrFbID'],'purchase_select_box','','','Select Branch');?> </td>
            <td class="al_right">To</td>
            <td><?php $erp->dropdownBranch('trf_to_branch',$tStatus,$ptr['ptrTbID'],'purchase_select_box','','','Select Branch');?> </td>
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
                    <th style="width:200px;">Remarks</th>
                    <th style="width:80px;">Item Quantity</th>
                </tr>
            </thead>

            <tbody id="pr_dt_sh">
                <?php
                    $query="
                    select
                    td.ptrdID,td.quantity,td.remarks,
                    p.pID,p.pName,p.brTitle,p.pcTitle
                    from ".$general->table(43)." td
                    left join ".$general->table(101)." p on(p.pID=td.pID)
                    where td.ptrID=".$ptr['ptrID'];
                    $i=1;
                    $pr=$db->fetchQuery($query);
                    foreach($pr as $p){
                    ?>
                    <tr id="sub_tr_<?=$p['ptrdID']?>">
                        <td>
                        <?=$i++?>
                        <input type="hidden" class="trf_p_pid" value="<?=$p['pID']?>">
                        </td>
                        <td><?=$p['pName']?></td>
                        <td><?=$p['brTitle']?></td>
                        <td><?=$p['pcTitle']?></td>
                        <td class="trf_p_remarks" contenteditable="true"><?=$p['remarks']?></td>
                        <td <?=NUMERIC_INPUT?> contenteditable="true" class="trf_p_inv_qty"><?=$p['quantity']?></td>
                    </tr>
                    <?php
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
                    <textarea id="trf_remarks" class="textarea_box"><?=$ptr['ptrRemarks']?></textarea>
                </td>
            </tr>
        </table>
    </div>
    <div class="purchase_bottom_area_right">
        <table class="purchase_bottom_right_table">
            <tr>
                <td>&nbsp;</td>
                <td> <input type="button" value="Update" id="invoice_submit_btn" onclick="transfer_edit_submit('<?=$voucherID?>')" class="purchase_btn purchase_btn_width"></td>
            </tr>
        </table>
    </div>
</div>