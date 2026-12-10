<?php
    $sID = intval($_GET['delivery_full_new']);
    $s = $db->get_rowData($general->table(30),'sID',$sID);
    if(empty($s)){
        $error='Invalid sell ' ;
    }
    if($s['sDeleviry']==0){
        $db->transactionStart();
        $data=array('sDeleviry'=>DELIVERY_STATUS_FULL_DRAFT);
        $where=array('sID'=>$sID);
        $update=$db->update($general->table(30),$data,$where);
        if($update==true){
            $data=array(
                'sID'   => $sID,
                'dTime' => TIME,
                'dType' => DELIVERY_STATUS_FULL_DRAFT
            );
            $erp->arrayUserInfoAdd($data);
            $dID=$db->insert($general->table(55),$data,'getId');
            if($dID==true){
                $bInvPrf=$db->get_data($general->table(39),'bID',$s['bID'],'bInvPrf');
                $data=array(
                    'dInvoiceId'=>$bInvPrf.'-DL'.str_pad($dID,5,0,STR_PAD_LEFT)
                );
                $update=$db->update($general->table(55),$data,$where);
                $d=$db->get_rowData($general->table(55),'sID',$sID);
            }else{$error=__LINE__;}
        }else{$error=__LINE__;}
        $ac=(!isset($error))?'COMMIT':'ROLLBACK';
        mysqli_query($GLOBALS['connection'], $ac);
    }
    elseif($s['sDeleviry']==DELIVERY_STATUS_FULL_DRAFT){
        $d=$db->get_rowData($general->table(55),'sID',$sID);
        if(!empty($d)){
            $dID=$d['dInvoiceId'];
        }
    }
    else{echo $s['sDeleviry'];}
    if(isset($d)){
        $products = $db->selectAll($general->table(106),'where sID='.$sID);
    ?>
    <table class="table table-striped table-bordered table-hover only_show">
        <tr>
            <td>Ship Address</td><td colspan="2"><input type="text" value="<?=$d['dShipAddres']?>" id="dl_ship_address" style="width: 88%;"></td>
            <td><input type="text" value="<?=$d['dInvoiceId']?>" disabled="disabled"></td>
        </tr>
        <tr>
            <td>Attention</td><td><input type="text" value="<?=$d['dAttention']?>" id="dl_attention"></td>
            <td>Delivery By</td><td><input type="text" value="<?=$d['dDeliveryBy']?>" id="dl_delivery_by"></td>
        </tr>
        <tr>
            <td>Delivery Man</td><td><input type="text" value="<?=$d['dDeliveryMan']?>" id="dl_delivery_man"></td>
            <td>Comments</td><td><input type="text" value="<?=$d['dComents']?>" id="dl_comments"></td>
        </tr>
    </table><br>
    <table class="table table-striped table-bordered table-hover only_show">
        <tr>
            <th>Item</th>
            <th>Qnty</th>
            <th>Serial</th>
        </tr>
        <tbody id="delivery_products_list">
            <?php
                foreach($products as $p){
                ?>
                <tr>
                    <td>
                        <input type="hidden" class="delivery_product" value="<?=$p['pID']?>">
                        <?=$p['pName']?>
                    </td>
                    <td><?=$p['quantity']?></td>
                    <td><a href="javascript:void();" onclick="delivery_get_serial('<?=$p['pID']?>')">Set Serial</a></td>
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    <div style="display: none;" id="contest_for_serial">
        <?php
            foreach($products as $p){
                $ps=$p['pID'];
            ?>
            <div id="dl_p_serial_<?=$ps?>" class="col-lg-12 dl_p_serial" style="display: none;">
                <div class="col-lg-12">
                    <div class="col-lg-12">
                        <div id="cus_msg_show"></div>
                        <table>
                            <tr>
                                <td>Serial</td>
                                <td><input type="text" class="dl_p_serial_input"></td>
                            </tr>
                            <tr>
                                <td>PO</td>
                                <td><input type="text" class="dl_p_po_input"></td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td>
                                <td><input type="button" class="btn btn-info dl_p_serial_btn" onclick="delivery_set_serial('<?=$ps?>')" value="Set"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-lg-12">
                        <table class="table table-bordered">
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
        <input type="button" value="Post" onclick="delivery_note_submit('<?=$d['dID']?>')" class="btn btn-info">
        <script type="text/javascript">
        </script>
    </div>
    <?php
    }
    else{
        echo 'Some problem there.';
    }
?>