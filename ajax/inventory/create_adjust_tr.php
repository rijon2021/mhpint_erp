<?php
    $adj_remarks=$_GET['adj_remarks'];
    $pID = intval($_GET['iid']);
    $adj_mode=intval($_GET['adj_mode']);
    $p = $db->get_rowData($general->table(101),'pID',$pID);
    if(empty($p)){echo 'e|Invalid product.';$error=__LINE__;}
    else{
        if($p['IsActive']!=1){echo 'e|Currently this product inactive';$error=__LINE__;}
        else{
            $inv_qnt        = intval($_GET['inv_qnt']);
            //            if(!isset($_GET['free'])){if($unit_price<=0){echo 'e|Invalid unit price.';$error=__LINE__;}}
            if($inv_qnt<1){echo 'e|Invalid invoice quentaty.';$error=__LINE__;}
        }
    }
    if(!isset($error)){
        echo 's|';
        $pUnique=$p['pID'].'_'.substr(TIME, -4);
    ?>
    <tr id="sell_p_inv{CURRENT_SERIAL}">
        <td>
            <span class="tr_sl_no"></span>
            <div style="display: none;">
                <input type="hidden" class="sell_p_pid" value="<?=$p['pID']?>">
                <input type="hidden" class="adj_remarks" value="<?=$adj_remarks?>">
                <input type="hidden" class="sell_p_unique" value="<?=$pUnique?>">
            </div>
        </td>
        <td><a href="javascript:void()" class="sale_p_name" onclick="saleSetDelivery('<?=$pUnique?>','<?=$p['pName']?>');"><?=$p['pName']?></a></td>
        <td><?=$p['brTitle']?></td>
        <td><?=$p['pcTitle']?></td>
        <?php
            if($adj_mode==PRODUCT_STOCK_IN){
            ?>
            <td <?=NUMERIC_INPUT?> contenteditable="true" class="adjust_qty"><?=$inv_qnt?></td>
            <td <?=NUMERIC_INPUT?> contenteditable="true"><?=0?></td>
            <?php
            }
            elseif($adj_mode==PRODUCT_STOCK_OUT){
            ?>
            <td <?=NUMERIC_INPUT?> contenteditable="true"><?=0?></td>
            <td <?=NUMERIC_INPUT?> contenteditable="true" class="adjust_qty"><?=$inv_qnt?></td>
            <?php
            }
        ?>
        <td><a href="javascript:void()" onclick="remove_row_by_id('sell_p_inv{CURRENT_SERIAL}');sell_final_count();saleDeliveryClassRemove('<?=$pUnique?>')">X</a></td>
    </tr>
    <?php
    }
?>