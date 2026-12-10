<?php
    $pbStatus   = $db->modulePermission(98,'bID');
    $veCode     = $_GET['finance_jve_edit_submit'];
    $acc_ref    = $_GET['acc_ref'];
    $acc_date   = $_GET['acc_date'];
    if($acc_date=='today'){$acc_date=TODAY_TIME;}else{
        $acc_date   = strtotime($acc_date);
    }
    $acc_v_type = intval(@$_GET['acc_v_type']);
    $v          =$db->get_rowData($general->table(59),'veCode',$veCode);
    if(empty($v)){$error=__LINE__;SetMessage(37,'Voucher');}
    elseif(!in_array($v['bID'],$pbStatus)){$error=__LINE__;SetMessage(37,'Voucher');}

    if($acc_date<TOW_YEAR_BEFOR_TIME){SetMessage(63,'Date');$error=__LINE__;}

    if($v['veType']==VE_TYPE_OPENING_BALANCE){
        $opEditStatus=$db->permission(59,'bID');
        if(!in_array($v['bID'],$opEditStatus)){$error=__LINE__;SetMessage(37,'Voucher');}
    }
    if(!isset($error)){
        $vcID       =($acc_v_type!=0)?$acc_v_type:$v['vcID'];
        $bID        = $v['bID'];
        $jve_tr_s_pr= $_GET['jve_tr_s_pr'];
        $jve_tr_v_lg= $_GET['jve_tr_v_lg'];
        $jve_tr_s_dr= $_GET['jve_tr_s_dr'];
        $jve_tr_s_cr= $_GET['jve_tr_s_cr'];
        //        $jve_tr_v_bt= $_GET['jve_tr_v_bt'];

        $totalDr=array();
        $totalCr=array();
        $pr = sanitize(explode('--*--',$jve_tr_s_pr));
        $lg = sanitize(explode(',',$jve_tr_v_lg));
        $dr = sanitize(explode(',',$jve_tr_s_dr));
        $cr = sanitize(explode(',',$jve_tr_s_cr));
        //        $bt = sanitize(explode(',',$jve_tr_v_bt));

        $ledgers=$db->selectAll($general->table(60),'where veID='.$v['veID']);
        if(empty($ledgers)){$error=__LINE__;SetMessage(66);}
        else{
            $general->arrayIndexChange($ledgers,'lID');
            foreach($lg as $l){if(!array_key_exists($l,$ledgers)){$error=__LINE__;SetMessage(63,'Ledger');}}
            foreach($ledgers as $k=>$l){if(!in_array($k,$lg)){$error=__LINE__;SetMessage(63,'Ledger');}}
        }
        if(!isset($error)){
            $changAmount=array();
            $totalDr=array();
            $totalCr=array();
            $vDatas=array();
            for($i=0;$i<count($lg);$i++){
                $lID=intval($lg[$i]);
                $cDr=floatval($dr[$i]);
                $cCr=floatval($cr[$i]);
                $l=$erp->accLedgerInfoByID($lID);
                $lb=$l['bID'];
                if(!isset($totalCr[$lb]))$totalCr[$lb]=0;
                if(!isset($totalDr[$lb]))$totalDr[$lb]=0;
                //if($cCr==0){if($cDr!=0){$totalDr[$lb]+=$cDr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                //if($cDr==0){if($cCr!=0){$totalCr[$lb]+=$cCr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                $vDatas[$ledgers[$lID]['leID']]=array(
                    'leAmountDr'    => $cDr,
                    'leAmountCr'    => $cCr
                );
                if(isset($_GET['pr_ed'])){
                    if($ledgers[$lID]['leParticulars']!=$pr[$i]){
                        $newCh=1;
                    }
                    $vDatas[$ledgers[$lID]['leID']]['leParticulars']=$pr[$i];
                }
                $chDr=$cDr-$ledgers[$lID]['leAmountDr'];
                $chCr=$cCr-$ledgers[$lID]['leAmountCr'];
                if($chDr!=0||$chCr!=0){$newCh=1;}
                $chAmount[$lID]=array(
                    'leAmountDr'=> $chDr,
                    'leAmountCr'=> $chCr
                );
            }
            if(empty($totalCr)){SetMessage(124);$error=__LINE__;}
            else{ 
                //check for branch adjustment
                foreach($totalCr as $i=>$vd){
                    //if($vd>0){if($vd!=$totalDr[$i]){SetMessage(125);$error=__LINE__;}}else{SetMessage(124);$error=__LINE__;}
                    $i++;
                }
                if(count($totalCr)>1){
                    $CrKeys=array_keys($totalCr);
                    if($totalCr[$CrKeys[0]]!=$totalCr[$CrKeys[1]]){$error=__LINE__;SetMessage(152);}
                }
            }

        }
        if(!isset($error)){
            $trStart=$db->transactionStart();
            if(isset($newCh)){
                foreach($vDatas as $leID=>$data){
                    $where=array('leID'=>$leID);
                    $update=$db->update($general->table(60),$data,$where);
                    if($update==false){$error=__LINE__;}
                }
                if(!isset($error)){
                    foreach($chAmount as $lID=>$d){
                        $l=$erp->accLedgerInfoByID($lID);
                        if($l['caID']==CHART_OF_ACCOUNT_RECEIVABLE&&$d['leAmountCr']!=0){
                            $c=$erp->customerInfoBylCode($l['lCode']);
                            $currentPay=$d['leAmountCr'];
                            if(!empty($c)){
                                if($currentPay>0){
                                    $salePay=$erp->salePayment($currentPay,$c['cID']);
                                    if($salePay==false){$error=__LINE__;SetMessage(66);}
                                }
                                else{
                                    $currentPay=-$currentPay;
                                    $allSell=$db->selectAll($general->table(30),'where sPay>0 and cID='.$c['cID'].' order by sID desc','sID,sPay');
                                    if(!empty($allSell)){
                                        foreach($allSell as $s){
                                            $sPay=$s['sPay'];
                                            if($sPay>0){
                                                if($sPay>=$currentPay){
                                                    $data=array('sPay'=>($s['sPay']-$currentPay));
                                                    $br=1;
                                                }
                                                else{
                                                    $data=array('sPay'=> 0);
                                                    $currentPay-=$sPay; 
                                                }
                                                $where=array('sID'=>$s['sID']);
                                                $update=$db->update($general->table(30),$data,$where);
                                                if($update==false){$error=__LINE__;SetMessage(66);}
                                            }
                                            if(isset($br)){break;}
                                        }
                                    }
                                }
                            }
                        }
                        elseif($l['caID']==CHART_OF_ACCOUNT_PAYABLE&&$d['leAmountDr']!=0){
                            $sup=$erp->supplierInfoBylCode($l['lCode']);
                            $currentPay=$d['leAmountDr'];
                            if(!empty($sup)){
                                if($currentPay>0){
                                    $purchasePay=$erp->purchasePayment($currentPay,$sup['supID']);
                                    if($purchasePay==false){$error=__LINE__;SetMessage(66);}
                                }
                                else{
                                    $currentPay=-$currentPay;
                                    $allPurchases=$db->selectAll($general->table(15),'where purPay>0 and supID='.$sup['supID'].' order by purID desc','purID,purPay');
                                    if(!empty($allPurchases)){
                                        foreach($allPurchases as $pur){
                                            $cPayable=$pur['purPay'];
                                            if($cPayable>0){
                                                if($cPayable>=$currentPay){
                                                    $data=array('purPay'=> $pur['purPay']-$currentPay);
                                                    $br=1;
                                                }
                                                else{
                                                    $data=array('purPay'=> $pur['purPay']-$cPayable);
                                                    $currentPay-=$cPayable; 
                                                }
                                                $where=array('purID'=>$pur['purID']);
                                                $update=$db->update($general->table(15),$data,$where);
                                                if($update==false){$error=__LINE__;SetMessage(66);}
                                            }
                                            if(isset($br)){break;}
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                if(!isset($error)){
                    $v['actionType']=1;
                    $v['actionTime']=TIME;
                    $dVeID=$db->insert($general->table(150),$v,'getId');
                    if($dVeID!==false){
                        foreach($ledgers as $data){
                            $data['dVeID']=$dVeID;
                            $insert=$db->insert($general->table(151),$data);
                            if($insert==false){$error=__LINE__;SetMessage(66);}
                        }
                    }else{$error=__LINE__;SetMessage(66);}
                }
            }
            else{
                if($acc_ref!=$v['refID']||$vcID!=$v['vcID']){
                    $insert=$db->insert($general->table(150),$v);
                    if($insert==false){$error=__LINE__;SetMessage(66);}
                }
            }

            $data=array(
                'veTime'    => $acc_date,
                'refID'     => $acc_ref,
                'vcID'      => $vcID,
                'modifiedBy'=> UID,
                'modifiedOn'=> TIME
            );
            $where=array('veID'=>$v['veID']);
            $update=$db->update($general->table(59),$data,$where);
            if($update==false){$error=__LINE__;SetMessage(66);}   
        }
    }
    //    if(!isset($error)){$error=__LINE__;}
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){
            $ac='COMMIT';
            $np=1;
            SetMessage(144);
        }else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'],$ac);
    }
    if(isset($np)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
