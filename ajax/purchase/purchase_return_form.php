<?php
    $purID = intval($_GET['purchase_return_form']);
    $pur = $db->get_rowData($general->table(15),'purID',$purID);
    if(empty($pur)){echo '<h3>Invalid purchase details request.</h3>' ;}
    else{
        $products = $db->selectAll($general->table(105),'where purID='.$purID);
    ?>
    <h2>Purchase Return Form <label><input type="checkbox" value="1" onchange="purchase_return_full_set(this.checked);"> Full Return</label></h2>
    <div class="col-lg-12" id="purchase_temp_msg"></div>
    <table class="table only_show">
        <tr>
            <th style="width: 3%;">SN</th>
            <th>Item Name</th>
            <th style="width: 7%;">Invoice QTY</th>
            <th style="width: 7%;">Return QTY</th>
            <th style="width: 8%;">Unit price</th>
            <th style="width: 8%;">Sub Amount</th>
            <th style="width: 8%;">Return Quantity</th>
            <th style="width: 15%;">Remarks</th>
        </tr>
        <?php
            $i=1;
            $oldCheck = $db->selectAll($general->table(36),'where purID='.$purID.' group by pID','purID,sum(quantity) as quantity,pID');
            if(!empty($oldCheck))$general->arrayIndexChange($oldCheck,'pID');
            foreach($products as $p){
                if(isset($oldCheck[$p['pID']]))
                {
                    $retQty=$oldCheck[$p['pID']]['quantity'];
                    $cQty=$p['invoiceQuantity']-$retQty;}
                else
                {$cQty=$p['invoiceQuantity'];$retQty=0;}
            ?>
            <tr class="purchase_returns" id="purchase_p_inv_<?=$p['pID']?>">
                <td>
                    <input type="hidden" class="purchase_p_r_pid" value="<?=$p['pID']?>">
                    <?=$i++?>
                </td>
                <td><?=$p['pName']?></td>
                <td class="pur_r_p_qty"><?=$cQty?></td>
                <td><?=$retQty?></td>
                <td><?=$p['unitPrice']?></td>
                <td><?=$p['amount']?></td>
                <td><input type="text" value="0" class="purchase_r_quantity" <?=($cQty<1)?'disabled':''?>></td>
                <td><input type="text" value="" class="purchase_r_remarks" <?=($cQty<1)?'disabled':''?>></td>
            </tr>
            <?php
            }    
        ?>
        <tr>
            <td colspan="7">&nbsp;</td>
            <td>
                <input type="button" value="Submit" id="purchase_r_submit_btn" class="btn btn-primary pull-right" onclick="purchase_return_submit('<?=$purID?>')">
                <input type="button" value="Cancel" id="sell_r_submit_btn" class="btn btn-primary pull-left" onclick="purchse_return_cancel()">
            </td>
        </tr>
    </table>
    <?php
    }
?>