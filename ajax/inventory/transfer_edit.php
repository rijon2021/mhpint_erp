<?php
    $eStatus=$db->permission(52,'bID');
    $voucherID=$_GET['transfer_edit'];
    $ptr=$db->get_rowData($general->table(42),'voucherID',$voucherID);
    if(empty($ptr)){$error=__LINE__;SetMessage(37,'Transfer note');}
    elseif(!in_array($ptr['ptrFbID'],$eStatus)){$error=__LINE__;SetMessage(59,'This Transfer note');}
    $query=" select td.ptrdID,td.quantity,td.pID,p.pName from ".$general->table(43)." td left join ".$general->table(8)." p on(p.pID=td.pID) where td.ptrID=".$ptr['ptrID'];
    $pr=$db->fetchQuery($query);
    $general->arrayIndexChange($pr,'pID');
    $trf_p_pid      = $_GET["trf_p_pid"];
    $trf_p_remarks  = $_GET["trf_p_remarks"];
    $trf_p_inv_qty  = $_GET["trf_p_inv_qty"];
    $trf_remarks    = $_GET["trf_remarks"];
    $trf_p_pid      = explode(',',$trf_p_pid);
    $trf_p_remarks  = explode(',',$trf_p_remarks);
    $trf_p_inv_qty  = explode(',',$trf_p_inv_qty);
    foreach($trf_p_pid as $l){if(!array_key_exists($l,$pr)){$error=__LINE__;SetMessage(63,'Product 1');}}
    foreach($pr as $k=>$l){if(!in_array($k,$trf_p_pid)){$error=__LINE__;SetMessage(63,'Product 2');}}
    if(!isset($error)){
        $trStart=$db->transactionStart();
        $nData=array();
        $diff=array();
        $pRemarks=array();
        $i=0;
        foreach($trf_p_pid as $pID){
            $p=$db->get_rowData($general->table(8),'pID',$pID);
            if($trf_p_inv_qty[$i]<1){SetMessage(array(99,$p['pName']));$error=__LINE__;}
            else{
                //if $change < 0  From Branch Minus
                //else To Branch Minus
                $pRemarks[$pID]=$trf_p_remarks[$i];
                $change=$pr[$pID]['quantity']-intval($trf_p_inv_qty[$i]);
                if($change!=0){
                    $nData[$pID]=$trf_p_inv_qty[$i];

                    $diff[$pID]=$change;
                    if($change<0){
                        $change=-$change;
                        $stock=$erp->productStockByID($pID,$ptr['ptrFbID']);
                        if($stock<$change){
                            $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$trf_from_branch);
                            if($minusSaleStatus==false){SetMessage(70,$p['pName'],$stock,$change);$error=__LINE__;}
                        }
                    }
                    else{
                        $stock=$erp->productStockByID($pID,$ptr['ptrTbID']);
                        if($stock<$change){
                            $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$trf_from_branch);
                            if($minusSaleStatus==false){SetMessage(70,$p['pName'],$stock,$change);$error=__LINE__;}
                        }
                    }
                }
                $i++;
            }
        }
        if(!empty($nData)){
            $ptrFbID=$ptr['ptrFbID'];
            $ptrTbID=$ptr['ptrTbID'];
            foreach($nData as $pID=>$quantity){
                $where=array('ptrID'=>$ptr['ptrID'],'pID'=>$pID);
                $data=array('quantity'=>$quantity,'remarks'=>$pRemarks[$pID]);
                $update=$db->update($general->table(43),$data,$where);
                if($update==true){
                    $changeQuantity=$diff[$pID];//whern minus(-) value
                    $pComWhere = 'where pID='.$pID.' and bID='.$ptrFbID;
                    $fStock = $erp->productStockByID($pID,$ptrFbID);

                    $fcQ = $fStock+$changeQuantity;

                    $stUp=$erp->productStockUpdate($fStock,$fcQ,array('pID'=>$pID,'bID'=>$ptrFbID));
                    if($stUp==true){
                        $stockLog=$erp->productStockLogCreate($pID,$ptrFbID,PRODUCT_ST_CH_BY_TRANSFER_OUT_EDIT,$ptr['ptrID'],$changeQuantity,$ptr['ptrDate'],$ptr['ptrDate']);
                        if($stockLog==true){
                            $tStock = $erp->productStockByID($pID,$ptrTbID);
                            $tcQ     = $tStock-$changeQuantity;
                            $stUp   = $erp->productStockUpdate($tStock,$tcQ,array('pID'=>$pID,'bID'=>$ptrTbID));
                            if($stUp==true){
                                $stockLog=$erp->productStockLogCreate($pID,$ptrTbID,PRODUCT_ST_CH_BY_TRANSFER_IN_EDIT,$ptr['ptrID'],-$changeQuantity,$ptr['ptrDate'],$ptr['ptrDate']);
                                if($stockLog==false){$error=__LINE__;}
                            }else{$error=__LINE__;}
                        }else{$error=__LINE__;}
                    }else{$error=__LINE__;}

                }
            }
            if(!isset($error)){
                $np=1;
                SetMessage(121,'Transfer');
            }
        }
        else{
            foreach($pRemarks as $pID=>$r){
                $where=array('ptrID'=>$ptr['ptrID'],'pID'=>$pID);
                $data=array('remarks'=>$r);
                $update=$db->update($general->table(43),$data,$where);
                if($update==false){$error=$error=__LINE__;SetMessage(66);}
            }
            if(!isset($error)){
                $np=1;
                SetMessage(121,'Transfer');
            }
        }
    }
    print_r($pRemarks);
    if(isset($trStart)){
        if(!isset($error)&&isset($np)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($np)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
