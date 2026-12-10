<?php
    $sID = intval($_GET['sale_return_form']);
    $sell = $db->get_rowData($general->table(30),'sID',$sID);
    if(empty($sell)){echo '<h3>Invalid sell details request.</h3>' ;}
    else{
        $oldCheck = $db->selectAll($general->table(35),'where sID='.$sID.' group by pID','sID,sum(quantity) as quantity,pID');
        if(!empty($oldCheck))$general->arrayIndexChange($oldCheck,'pID');

        $c = $db->get_rowData($general->table(22),'cID',$sell['cID']);
        $products = $db->selectAll($general->table(106),'where sID='.$sID);
        if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
    ?>
    <h2>Sell Return Form <label><input type="checkbox" value="1" onchange="sale_return_full_set(this.checked);"> Full Return</label></h2>
    <div class="col-lg-12" id="sell_temp_msg"><?=show_msg()?></div>
    <table class="table only_show">
        <tr>
            <th style="width: 3%;">SN</th>
            <th>Item Name</th>
            <th style="width: 7%;">Invoice QTY</th>
            <th style="width: 7%;">Return QTY</th>
            <th style="width: 7%;">Current QTY</th>
            <th style="width: 10%;">Unit price</th>
            <th style="width: 10%;">Amount</th>
            <th style="width: 10%;">Return Quantity</th>
            <th style="width: 20%;">Remarks</th>
        </tr>
        <?php
            $i=1;
            foreach($products as $p){
                if(isset($oldCheck[$p['pID']]))
                {
                    $retQty=$oldCheck[$p['pID']]['quantity'];
                    $cQty=$p['quantity']-$retQty;}
                else
                {$cQty=$p['quantity'];$retQty=0;}
            ?>
            <tr class="sell_returns" id="sell_p_inv_<?=$p['pID']?>">
                <td>
                    <input type="hidden" class="sell_p_r_pid" value="<?=$p['pID']?>">
                <?=$i++?></td>
                <td><?=$p['pName']?></td>
                <td><?=$p['quantity']?></td>
                <td><?=$retQty?></td>
                <td class="sell_p_r_qty"><?=$cQty?></td>
                <td><?=$p['unitPrice']?></td>
                <td><?=$p['amount']?></td>
                <td><input type="text" value="0" class="sell_r_quantity" <?=($cQty<1)?'disabled':''?>></td>
                <td><input type="text" value="" class="sell_r_remarks" <?=($cQty<1)?'disabled':''?>></td>
            </tr>
            <?php
            }    
        ?>
        <tr>
            <td colspan="8">&nbsp;</td>
            <td>
                <input type="button" value="Submit" id="sell_r_submit_btn" class="btn btn-primary pull-right" onclick="sale_return_submit('<?=$sID?>')">
                <input type="button" value="Cancel" id="sell_r_submit_btn" class="btn btn-primary pull-right" onclick="sale_return_cancel()">
            </td>
        </tr>
    </table>
    <?php
    }
?>