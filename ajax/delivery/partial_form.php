<?php
    $sID = intval($_GET['delivery_partial_form']);
    $s = $db->get_rowData($general->table(30),'sID',$sID);
    if(empty($s)){
        $error=__LINE__;
        echo 'Invalid sell ' ;
    }
    if($s['sDeleviry']==0){
        mysqli_query($GLOBALS['connection'], 'SET AUTOCOMMIT=0;');mysqli_query($GLOBALS['connection'], 'START TRANSACTION;');
        $data=array('sDeleviry'=>DELIVERY_STATUS_PARTIAL_DRAFT);
        $where=array('sID'=>$sID);
        $update=$db->update($general->table(30),$data,$where);
        if($update==false){
            $error=__LINE__;
            echo 'Some problem there.';
        }
        $ac=(!isset($error))?'COMMIT':'ROLLBACK';
        mysqli_query($GLOBALS['connection'], $ac);
    }
    elseif($s['sDeleviry']==DELIVERY_STATUS_FULL_COMPLETE){
        echo 'This Invoice already Full Delivery complete.<br>';
        $error=__LINE__;
    }
    elseif($s['sDeleviry']==DELIVERY_STATUS_PARTIAL_COMPLETE){
        echo 'This Invoice already Partial Delivery complete.<br>';
        $error=__LINE__;
    }
    elseif($s['sDeleviry']==DELIVERY_STATUS_FULL_DRAFT){
        echo 'This Invoice already full delivery draft.<br>';
        $error=__LINE__;
    }
    if(!isset($error)){
        $products = $db->selectAll($general->table(106),'where sID='.$sID);
    ?>
    <div class="col-lg-12">
        <table class="table table-striped table-bordered table-hover only_show">
            <tr>
                <td>Ship Address</td><td colspan="2"><input type="text" value="" id="dl_ship_address" style="width: 88%;"></td>
                <td><input type="text" disabled="disabled" value="Auto Generate"></td>
            </tr>
            <tr>
                <td>Attention</td><td><input type="text" value="" id="dl_attention"></td>
                <td>Delivery By</td><td><input type="text" value="" id="dl_delivery_by"></td>
            </tr>
            <tr>
                <td>Delivery Man</td><td><input type="text" value="" id="dl_delivery_man"></td>
                <td>Comments</td><td><input type="text" value="" id="dl_comments"></td>
            </tr>
        </table><br>
    </div>
    <div class="col-lg-12">
        <table class="table table-striped table-bordered table-hover only_show">
            <tr>
                <th>Item</th>
                <th>Delivery Order</th>
                <th>Total Delivered</th>
                <th>Partial Delivery</th>
                <th>Serial</th>
            </tr>
            <tbody id="delivery_products_list">
                <?php
                    $tDelivery = $erp->getTotalDelivery($sID);
                    foreach($products as $p){
                        if(isset($tDelivery[$p['pID']])){
                            $td=intval($tDelivery[$p['pID']]['total']);
                        }else{$td=0;}
                        $rem=$p['quantity']-$td;
                    ?>
                    <tr id="prd_row_<?=$p['pID']?>">
                        <td>
                            <input type="hidden" class="delivery_product" value="<?=$p['pID']?>">
                            <?=$p['pName']?>
                        </td>
                        <td><?=$p['quantity']?></td>
                        <td><?=$td?></td>
                        <td contenteditable="true" id="prd_qty_<?=$p['pID']?>"><?=$rem?></td>
                        <td><a href="javascript:void();" onclick="delivery_get_serial('<?=$p['pID']?>')">Set Serial</a></td>
                    </tr>
                    <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
    <div style="display: none;" id="contest_for_serial">
        <?php
            foreach($products as $p){
                $ps=$p['pID'];
            ?>
            <div id="dl_p_serial_<?=$ps?>" class="col-lg-12 dl_p_serial" style="display: none;">
                <div class="col-lg-12">
                    <div class="col-lg-12">
                        <div id="cus_msg_show"></div>
                        <div style="border: 1px solid #ccc; margin: 7px 0px; padding: 6px;">
                            <table>
                                <tr>
                                    <td>Serial &nbsp;</td>
                                    <td><input type="text" class="dl_p_serial_input" style="margin-bottom:3px;"></td>
                                </tr>
                                <tr>
                                    <td>PO &nbsp;</td>
                                    <td><input type="text" class="dl_p_po_input" style="margin-bottom:3px;"></td>
                                </tr>
                                <tr>
                                    <td>&nbsp;</td>
                                    <td><input type="button" class="btn btn-info dl_p_serial_btn" onclick="delivery_set_serial('<?=$ps?>')" value="Set"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <table class="table table-bordered only_show">
                            <tr>
                                <th>Serial</th>
                                <th>PO</th>
                                <th>X</th>
                            </tr>
                            <tbody id="serial_inputs_<?=$ps?>">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
            }
        ?>
        <input type="button" value="Post" onclick="delivery_note_part_submit('<?=$sID?>')" class="btn btn-info">
    </div>
    <?php
    }
?>