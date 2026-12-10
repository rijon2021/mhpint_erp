<?php
    $dID=intval($_POST['delivery_part_edit_submit']);
    $d=$db->get_rowData($general->table(55),'dID',$dID);
    if(!empty($d)){
        $deliveryThis=$db->selectAll($general->table(56),'where dID='.$dID);
        $general->arrayIndexChange($deliveryThis,'pID');
        $sID=$d['sID'];
        $s=$db->get_rowData($general->table(30),'sID',$sID);
        $products = $db->selectAll($general->table(106),'where sID='.$sID,'pID,quantity');
        $general->arrayIndexChange($products,'pID');
        if(isset($_POST['product'])){$dPrSerials=$_POST['product'];}else{$dPrSerials=array();}
        $dl_ship_address    = $_POST['dl_ship_address'];
        $dl_attention       = $_POST['dl_attention'];
        $dl_delivery_by     = $_POST['dl_delivery_by'];
        $dl_delivery_man    = $_POST['dl_delivery_man'];
        $dl_comments        = $_POST['dl_comments'];
        $prdQty             = $_POST['prd_qty'];
        $dProducts=array();
        $sNp=array();
        foreach($dPrSerials as $k=>$psp){
            if(array_key_exists($k,$products)){
                if(!empty($psp)){
                    foreach($psp as $ps){
                        $sNp[]=array(
                            'pID'   => $k,
                            'srlNo' => $ps['s'],
                            'pO'    => $ps['p']
                        );
                    }
                }
            }else{SetMessage(63,'Product select for delivery');$error=__LINE__;}

        }
        $tDelivery = $erp->getTotalDelivery($sID);
        foreach($prdQty as $k=>$pq){
            if(isset($tDelivery[$k])){
                $td=intval($tDelivery[$k]['total']);
            }else{$td=0;}
            if(array_key_exists($k,$deliveryThis)){$td-=$deliveryThis[$k]['ddQty'];}
            $rem=$products[$k]['quantity']-$td;
            if($pq>0){
                if($pq<=$rem){
                    if(array_key_exists($k,$products)){
                        $dProducts[$k]= array(
                            'pID'     => $k,
                            'sID'     => $sID,
                            'ddQty'   => $pq
                        );
                    }else{SetMessage(63,'Product select for delivery');$error=__LINE__;}
                }else{
                    $pInfo = $erp->productInfoByID($k);
                    SetMessage(120,$pInfo['pName'],$rem,$pq);$error=__LINE__;
                }
            }
        }
        $dType=DELIVERY_STATUS_FULL_COMPLETE;
        if($d['dType']==DELIVERY_STATUS_FULL_COMPLETE||$d['dType']==DELIVERY_STATUS_FULL_DRAFT){
            foreach($products as $p){
                if(array_key_exists($p['pID'],$dProducts)){
                    if($p['quantity']!=$dProducts[$p['pID']]['ddQty']){
                        $dType=DELIVERY_STATUS_PARTIAL_COMPLETE;break;
                    }
                }else{$dType=DELIVERY_STATUS_PARTIAL_COMPLETE;break;}
            }
        }else{$dType=DELIVERY_STATUS_PARTIAL_COMPLETE;}
        if(!isset($error)){if(empty($dProducts)){$error=__LINE__;SetMessage(111,'Product List');}}
        if(!isset($error)){
            $trStart=$db->transactionStart();
            $data=array(
                'dType'         => $dType,
                'dShipAddres'   => $dl_ship_address,
                'dAttention'    => $dl_attention,
                'dDeliveryBy'   => $dl_delivery_by,
                'dDeliveryMan'  => $dl_delivery_man,
                'dComents'      => $dl_comments,
                'modifiedBy'    => UID,
                'modifiedOn'    => TIME
            );
            $where=array('dID'=>$dID);
            $update=$db->update($general->table(55),$data,$where);
            if($update==false){$error=$error=__LINE__;SetMessage(66);}
            if(!isset($error)){
                $delete=$db->delete($general->table(57),array('dID'=>$dID));if($delete==false){$error=$error=__LINE__;SetMessage(66);}
                foreach($sNp as $psp){
                    $psp['dID']=$dID;
                    $insert=$db->insert($general->table(57),$psp);
                    if($insert==false){$error=__LINE__;SetMessage(66);break;}
                }
                $delete=$db->delete($general->table(56),array('dID'=>$dID));if($delete==false){$error=$error=__LINE__;SetMessage(66);}
                foreach($dProducts as $dp){
                    $dp['dID']=$dID;
                    $insert=$db->insert($general->table(56),$dp);
                    if($insert==false){$error=__LINE__;break;}
                }
                if(!isset($error)){
                    $sProducts = $db->selectAll($general->table(106),'where sID='.$sID);
                    $tDelivery = $erp->getTotalDelivery($sID);
                    foreach($sProducts as $p){
                        if(isset($tDelivery[$p['pID']])){$td=intval($tDelivery[$p['pID']]['total']);}else{$td=0;}
                        $rem=$p['quantity']-$td;
                        if($rem>0){$sDel=DELIVERY_STATUS_PARTIAL_DRAFT;break;}else{$sDel=DELIVERY_STATUS_PARTIAL_COMPLETE;}
                    }
                    if($s['sDeleviry']!=$sDel){
                        $data=array('sDeleviry'=>$sDel);
                        $where=array('sID'=>$s['sID']);
                        $update=$db->update($general->table(30),$data,$where);
                        if($update==false){$error=__LINE__;SetMessage(66);}
                    }
                }
            }
        }

    }else{SetMessage(37,'Delivery.');$error=__LINE__;}
    //    if(!isset($error)){$error=__LINE__;}
    if(isset($trStart)){
        if(!isset($error)){SetMessage(119);$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
