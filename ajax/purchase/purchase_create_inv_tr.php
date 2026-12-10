<?php
    $pID = intval($_GET['iid']);
    $p = $db->get_rowData($general->table(101),'pID',$pID);
    if(!empty($p)){
        if($p['IsActive']==1){
            $inv_qnt = intval($_GET['inv_qnt']);
            $unit_price = floatval($_GET['unit_price']);
            if($inv_qnt!=0){
                if($unit_price!=0){
                    echo 's|';
                ?>
                <tr id="p_inv{CURRENT_SERIAL}">
                    <td>
                    <span class="pur_tr_sl"></span>
                        <div style="display: none;">
                            <input type="hidden" class="p_inv_p_pid" value="<?=$p['pID']?>">
                        </div>
                    </td>
                    <td><?=$p['pName']?></td>
                    <td><?=$p['brTitle']?></td>
                    <td><?=$p['pcTitle']?></td>
                    <td <?=NUMERIC_INPUT?> contenteditable="true" class="p_inv_qty"><?=$inv_qnt?></td>
                    <td <?=NUMERIC_INPUT?> contenteditable="true" class="p_inv_price"><?=$unit_price?></td>
                    <td class="p_inv_total"><?=$inv_qnt*$unit_price?></td>
                    <td><a href="javascript:void()" onclick="remove_row_by_id('p_inv{CURRENT_SERIAL}');final_total_count('')">X</a></td>
                </tr>
                <?php
                }
                else{echo 'e|Invalid unit price.';}
            }
            else{echo 'e|Invalid invoice quentaty.';}
        }
        else{echo 'e|Currently this product inactive';}
    }
    else{echo 'e|Invalid product.';}
?>
