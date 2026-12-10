<?php
    $dID=intval($_POST['delivery_full_update']);
    //    print_r($_POST);
    $d=$db->get_rowData($general->table(55),'dID',$dID);
    if(!empty($d)){
        if($d['dType']==DELIVERY_STATUS_PARTIAL_DRAFT){SetMessage(122);$error=__LINE__;}
        elseif($d['dType']==DELIVERY_STATUS_FULL_COMPLETE){SetMessage(123);$error=__LINE__;}
    }
    else{SetMessage(63,'Delivery request.');$error=__LINE__;}
    if(!isset($error)){
        $s                  = $db->get_rowData($general->table(30),'sID',$d['sID']);
        $products           = $db->selectAll($general->table(106),'where sID='.$d['sID'],'pID,quantity');
        $general->arrayIndexChange($products,'pID');
        $dl_ship_address    = $_POST['dl_ship_address'];
        $dl_attention       = $_POST['dl_attention'];
        $dl_delivery_by     = $_POST['dl_delivery_by'];
        $dl_delivery_man    = $_POST['dl_delivery_man'];
        $dl_comments        = $_POST['dl_comments'];
        $dProducts=array();
        $sNp=array();
        if(isset($_POST['product'])){
            $dPrSerials         = $_POST['product'];
            foreach($dPrSerials as $k=>$psp){
                if(array_key_exists($k,$products)){
                    if(!empty($psp)){
                        foreach($psp as $ps){
                            $sNp[]=array(
                                'dID'   => $dID,
                                'pID'   => $k,
                                'srlNo' => $ps['s'],
                                'pO'    => $ps['p']
                            );
                        }
                    }
                }
                else{SetMessage(63,'Product select for delivery');$error=__LINE__;}
            }
        }
        foreach($products as $k=>$pq){
            $dProducts[$k]= array(
                'dID'     => $dID,
                'pID'     => $k,
                'ddQty'   => $pq['quantity']
            );
        }
        if(!isset($error)){
            $trStart=$db->transactionStart();
            $update=$erp->deliveryFullUpdate($s['sID'],$dID,$dl_ship_address,$dl_attention,$dl_delivery_by,$dl_delivery_man,$dl_comments,$dProducts,$sNp);
            if($update==false){$error=$error=__LINE__;SetMessage(66);}
            /*foreach($sNp as $psp){
                $insert=$db->insert($general->table(57),$psp);
                if($insert==false){$error=__LINE__;SetMessage(66);}
            }
            if(!isset($error)){
                $data=array('sDeleviry'=>DELIVERY_STATUS_FULL_COMPLETE);
                $where=array('sID'=>$s['sID']);
                $update=$db->update($general->table(30),$data,$where);
                if($update==false){$error=__LINE__;SetMessage(66);}
                if(!empty($dProducts)){
                    foreach($dProducts as $dp){
                        $insert=$db->insert($general->table(56),$dp);
                        if($insert==false){$error=__LINE__;break;}
                    }
                }
                $data=array(
                    'dType'         => DELIVERY_STATUS_FULL_COMPLETE,
                    'dShipAddres'   => $dl_ship_address,
                    'dAttention'    => $dl_attention,
                    'dDeliveryBy'   => $dl_delivery_by,
                    'dDeliveryMan'  => $dl_delivery_man,
                    'dComents'      => $dl_comments,
                    'dEntryTime'    => TIME
                );
                $where=array('dID' => $dID);
                $update=$db->update($general->table(55),$data,$where);
                if($update==false){$error=__LINE__;SetMessage(66);}
            }*/
        }
    }

    if(isset($trStart)){
        if(!isset($error)){SetMessage(119);$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(!isset($error)){echo 's|';}else{echo 'e|'.$error;}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
<?php
    if(isset($trStart)){echo '|'.$d['dInvoiceId'];}
?>
