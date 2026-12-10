<?php
    $sID=intval($_POST['delivery_note_part_submit']);
    $s=$db->get_rowData($general->table(30),'sID',$sID);
    if(!empty($s)){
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
        if(!isset($error)){if(empty($dProducts)){$error=__LINE__;SetMessage(111,'Product List');}}
        if(!isset($error)){
            mysqli_query($GLOBALS['connection'], 'SET AUTOCOMMIT=0;');mysqli_query($GLOBALS['connection'], 'START TRANSACTION;');$trStart=1;
            $data=array(
                'sID'           => $sID,
                'dType'         => DELIVERY_STATUS_PARTIAL_DRAFT,
                'dShipAddres'   => $dl_ship_address,
                'dAttention'    => $dl_attention,
                'dDeliveryBy'   => $dl_delivery_by,
                'dDeliveryMan'  => $dl_delivery_man,
                'dComents'      => $dl_comments,
                'dTime'         => TIME,
                'dEntryTime'    => TIME
            );
            $erp->arrayUserInfoAdd($data);
            $dID=$db->insert($general->table(55),$data,'getId');
            if($dID==true){
                $bInvPrf=$db->get_data($general->table(39),'bID',$s['bID'],'bInvPrf');
                $dInvoiceId=$bInvPrf.'-DL'.str_pad($dID,5,0,STR_PAD_LEFT);
                $data=array('dInvoiceId'=>$dInvoiceId);
                $where=array('dID'=>$dID);
                $update=$db->update($general->table(55),$data,$where);
                if($update==false){$error=__LINE__;SetMessage(66);}

            }else{$error=$error=__LINE__;SetMessage(66);}

            if(!isset($error)){
                foreach($sNp as $psp){
                    $psp['dID']=$dID;
                    $insert=$db->insert($general->table(57),$psp);
                    if($insert==false){$error=__LINE__;SetMessage(66);break;}
                }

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
    }else{SetMessage(63,'invoice delivery request.');$error=__LINE__;}
//    if(!isset($error)){$error=__LINE__;}
    if(isset($trStart)){
        if(!isset($error)){SetMessage(119);$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
<?php
    if(isset($dInvoiceId)){echo '|'.$dInvoiceId;}
?>