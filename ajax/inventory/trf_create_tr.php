<?php
    $pID = intval($_GET['iid']);
    $p = $db->get_rowData($general->table(101),'pID',$pID);
    if(!empty($p)){
        $general->arrayContentShow($p);
        $inv_qnt        = intval($_GET['inv_qnt']);
        $item_remarks   = $_GET['item_remarks'];
        $prsellInfo = $db->getRowData($general->table(23),'where pID='.$pID);
        if($inv_qnt!=0){
            if(!isset($error)){
                echo 's|';
            ?>
            <tr id="trf_p_inv{CURRENT_SERIAL}">
                <td>
                    <span class="trf_sl_no"></span>
                    <div style="display: none;">
                        <input type="hidden" class="trf_p_pid" value="<?=$p['pID']?>">
                    </div>
                </td>
                <td><?=$p['pName']?></td>
                <td><?=$p['brTitle']?></td>
                <td><?=$p['pcTitle']?></td>
                <td class="trf_p_remarks" contenteditable="true"><?=$item_remarks?></td>
                <td <?=NUMERIC_INPUT?> contenteditable="true" class="trf_p_inv_qty"><?=$inv_qnt?></td>
                <td><a href="javascript:void()" onclick="remove_row_by_id('trf_p_inv{CURRENT_SERIAL}');">X</a></td>
            </tr>
            <?php
            }else{echo $error;}
        }else{echo 'e|Invalid Transfer quentaty.';}
    }else{echo 'e|Invalid product.';}
?>
