<?php
    $pID = intval($_GET['iid']);
    $p = $db->get_rowData($general->table(101),'pID',$pID);
    if(empty($p)){echo 'e|Invalid product.';$error=__LINE__;}
    else{
        if($p['IsActive']!=1){echo 'e|Currently this product inactive';$error=__LINE__;}
        else{
            $inv_qnt        = intval($_GET['inv_qnt']);
            $unit_price     = intval($_GET['sell_unit_prc']);
//            if(!isset($_GET['free'])){if($unit_price<=0){echo 'e|Invalid unit price.';$error=__LINE__;}}
            if($inv_qnt<1){echo 'e|Invalid invoice quentaty.';$error=__LINE__;}
        }
    }
    if(!isset($error)){
        echo 's|';
        $pUnique=$p['pID'].'_'.substr(TIME, -4);
        $amount = $unit_price*$inv_qnt;
    ?>
    <tr id="sell_p_inv{CURRENT_SERIAL}">
        <td>
            <span class="tr_sl_no"></span>
            <div style="display: none;">
                <input type="hidden" class="sell_p_pid" value="<?=$p['pID']?>">
                <input type="hidden" class="sell_p_unique" value="<?=$pUnique?>">
            </div>
        </td>
        <td><a href="javascript:void()" class="sale_p_name" onclick="saleSetDelivery('<?=$pUnique?>','<?=$p['pName']?>');"><?=$p['pName']?></a></td>
        <td><?=$p['brTitle']?></td>
        <td><?=$p['pcTitle']?></td>
        <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_inv_qty"><?=$inv_qnt?></td>
        <td <?=NUMERIC_INPUT?> contenteditable="true" class="sell_p_unt_prc"><?=$unit_price?></td>
        <td class="sell_p_subtotal"><?=$amount?></td>
        <td><a href="javascript:void()" onclick="remove_row_by_id('sell_p_inv{CURRENT_SERIAL}');sell_final_count();saleDeliveryClassRemove('<?=$pUnique?>')">X</a></td>
    </tr>
    <?php
    }
?>
