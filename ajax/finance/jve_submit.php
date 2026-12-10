<?php
    if(isset($_GET['from_ch'])){
        $cnaID=intval($_GET['from_ch']);
        $cna=$db->get_rowData($general->table(71),'cnaID',$cnaID);
        if(empty($cnaID)){
            $error=__LINE__;SetMessage(63,'Invalid Selection');
        }
        else{
            $bID            = $cna['bID'];
            $acc_date       = strtotime($_GET['ch_p_date']);
            $dLID           = intval($_GET['ch_t_ladger_ch']);
            $draft_no       = 'none';
            $save_type      = 'm';
            $vcID           = ACCOUNT_PAYMENT_VCID;
            $refID          = $_GET['ch_ref'];
            $ch_amount      = intval($_GET['ch_amount']);
            if($ch_amount<=0){$error=__LINE__;SetMessage(63,'Amount');}

            $dl=$erp->accLedgerInfoByID($dLID);
            if(empty($dl)){$error=__LINE__.'d'.$dLID;SetMessage(63,'Debit Ledger');}
            $jve_tr_v_lg        = $dLID.','.$cna['lID'];
            $jve_tr_v_pm        = ACCOUNT_CHEQUE_BALANCE_PMID.','.ACCOUNT_CHEQUE_BALANCE_PMID;
            $jve_tr_s_pr        = $_GET['ch_remarks'].','.$_GET['ch_remarks'];
            $jve_tr_s_dr        = $ch_amount.',0';
            $jve_tr_s_cr        = '0,'.$ch_amount;
        }
    }
    else{
        $bID                = intval($_GET['acc_branch']);
        $acc_date           = strtotime($_GET['acc_date']);
        $draft_no           = $_GET['draft_no'];
        $save_type          = $_GET['save_type'];
        $vcID               = intval($_GET['acc_v_type']);
        $refID              = $_GET['acc_ref'];
        $jve_tr_v_lg        = $_GET['jve_tr_v_lg'];
        $jve_tr_v_pm        = $_GET['jve_tr_v_pm'];
        $jve_tr_s_pr        = $_GET['jve_tr_s_pr'];
        $jve_tr_s_dr        = $_GET['jve_tr_s_dr'];
        $jve_tr_s_cr        = $_GET['jve_tr_s_cr'];
    }

    //    $save_type          = 'draft';
    $b=$erp->branchInfoByID($bID);
    if(empty($b)){SetMessage(63,'Branch');$error=__LINE__;}
    if($acc_date<TOW_YEAR_BEFOR_TIME){SetMessage(63,'Date');$error=__LINE__;}
    if(!isset($error)){
        $vc=$db->get_rowData($general->table(65),'vcID',$vcID);
        if(empty($vc)){SetMessage(63,'Entry type');$error=__LINE__;}
        elseif($vc['vcOnlySystem']!=0){SetMessage(63,'Entry type');$error=__LINE__;}
        if(empty($jve_tr_v_lg)){SetMessage(124);$error=__LINE__;}
    }

    $totalDr=array();
    $totalCr=array();
    if(isset($_GET['delimiter'])){$delimiter='--*--';}else{$delimiter=',';}
    $lg = sanitize(explode($delimiter,$jve_tr_v_lg));
    $pms= sanitize(explode($delimiter,$jve_tr_v_pm));
    if($refID=='voucher_id'){$prs=$jve_tr_s_pr;}
    else{$prs=explode($delimiter,$jve_tr_s_pr);}
    $dr = sanitize(explode($delimiter,$jve_tr_s_dr));
    $cr = sanitize(explode($delimiter,$jve_tr_s_cr));

    if($draft_no!='none'){
        $dddd=$draft_no;
        $draft_no=intval($draft_no);
        if($draft_no==0){SetMessage(array(37,'Draft Journal Voucher #'.$dddd.'#'));$error=__LINE__;}
        else{
            $draft=$db->get_rowData($general->table(69),'veID',$draft_no);
            if(empty($draft)){SetMessage(array(37,'Draft Journal Voucher'));$error=__LINE__;}
            else{$veCode=$draft['veCode'];}
        }
    }
    if(!isset($error)){
        $trStart=$db->transactionStart();
        if($save_type=='draft'){
            $vDatas=array();
            for($i=0;$i<count($lg);$i++){
                $lID=intval($lg[$i]);
                $pmID=intval($pms[$i]);
                if($refID=='voucher_id'){$pr=$jve_tr_s_pr;}else{$pr=($prs[$i]!='none')?$prs[$i]:'';}
                $cDr=floatval($dr[$i]);
                $cCr=floatval($cr[$i]);
                $l=$erp->accLedgerInfoByID($lID);
                if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
                //                elseif($l['bID']!=$bID){SetMessage(63,'Ledger or branch');$error=__LINE__;}
                else{
                    $lb=$l['bID'];
                    if(!isset($totalDr[$lb])){$totalDr[$lb]=0;}
                    if(!isset($totalCr[$lb])){$totalCr[$lb]=0;}
                    $pm=$erp->accPMInfoByID($pmID);
                    if(empty($pm)){SetMessage(63,'Payment mode for '.$l['lTitle']);$error=__LINE__;}
                    if($cCr==0){if($cDr!=0){$totalDr[$lb]+=$cDr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                    if($cDr==0){if($cCr!=0){$totalCr[$lb]+=$cCr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                    $vDatas[]=array(
                        'lID'           => $lID,
                        'pmID'          => $pmID,
                        'leAmountDr'    => $cDr,
                        'leAmountCr'    => $cCr,
                        'leParticulars' => $pr
                    );
                }

            }
            if(empty($totalCr)){SetMessage(124);$error=__LINE__;}
            else{
                foreach($totalCr as $i=>$v){
                    if($totalCr[$i]>0){
                        if($totalCr[$i]!=$totalDr[$i]){SetMessage(125);$error=$totalCr[$i].' '.$totalDr[$i];}
                    }else{SetMessage(124);$error=__LINE__;}
                    //                        $i++;
                }
            }
            if(!isset($error)){
                $data=array(
                    'bID'       => $bID,
                    'vcID'      => $vcID,
                    'veTime'    => $acc_date
                );
                if($refID!='voucher_id'){
                    $data['refID'] = $refID;
                }
                if($draft_no=='none'){
                    $erp->arrayUserInfoAdd($data);
                }
                else{
                    $data['modifiedBy'] = UID;
                    $data['modifiedOn'] = TIME;
                }
                if($draft_no!='none'){
                    $veID=$draft_no;
                    $where=array('veID'=>$draft_no);
                    $update=$db->update($general->table(69),$data,$where);
                    if($update==true){
                        if($db->delete($general->table(70),$where)==false){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__;SetMessage(66);}
                }
                else{
                    $veCode=($db->maxID($general->table(59),'veID'))+1;
                    $veCode=$b['bInvPrf'].'-'.str_pad($veCode,4,0,STR_PAD_LEFT);
                    $data['veCode']=$veCode;
                    if($refID=='voucher_id'){$data['refID']=$veCode;}
                    $veID=$db->insert($general->table(59),$data,'getId');
                    if($veID!=false){
                        $data['veID']=$veID;
                        $insert=$db->insert($general->table(69),$data);
                        if($insert==false){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__;SetMessage(66);}
                }
                if($veID!=false){
                    //draft ledger entry
                    foreach($vDatas as $vd){
                        if(isset($error)){break;}
                        $vd['veID']     = $veID;
                        //                        if($refID=='voucher_id'){$vd['refID']=$veCode;}
                        $erp->arrayUserInfoAdd($vd);
                        $insert=$db->insert($general->table(70),$vd);
                        if($insert==false){SetMessage(66);$error=__LINE__;}
                    }
                }else{SetMessage(66);$error=(isset($error))?$error:__LINE__;}
            }
        }
        else{
            if($draft_no!='none'){
                $vDatas=array();
                for($i=0;$i<count($lg);$i++){
                    $lID=intval($lg[$i]);
                    $pmID=intval($pms[$i]);
                    if($refID=='voucher_id'){$pr=$jve_tr_s_pr;}else{$pr=($prs[$i]!='none')?$prs[$i]:'';}
                    //                    $pr=($prs[$i]!='none')?$prs[$i]:'';
                    $cDr=floatval($dr[$i]);
                    $cCr=floatval($cr[$i]);
                    $l=$erp->accLedgerInfoByID($lID);
                    if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
                    //                    elseif($l['bID']!=$bID){SetMessage(63,'Ledger or branch');$error=__LINE__;}
                    else{
                        $lb=$l['bID'];
                        if(!isset($totalDr[$lb]))$totalDr[$lb]=0;
                        if(!isset($totalCr[$lb]))$totalCr[$lb]=0;

                        $pm=$erp->accPMInfoByID($pmID);
                        if(empty($pm)){SetMessage(63,'Payment mode for '.$l['lTitle']);$error=__LINE__;}

                        if($cCr==0){if($cDr!=0){$totalDr[$lb]+=$cDr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                        if($cDr==0){if($cCr!=0){$totalCr[$lb]+=$cCr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                        $vDatas[]=array(
                            'veID'          => $draft_no,
                            'lID'           => $lID,
                            'pmID'          => $pmID,
                            'leAmountDr'    => $cDr,
                            'leAmountCr'    => $cCr,
                            'leParticulars' => $pr
                        );
                    }
                }
                //if($totalCr>0){if($totalCr!=$totalDr){SetMessage(125);$error=__LINE__;}}else{SetMessage(124);$error=__LINE__;}

                foreach($totalCr as $i=>$v){
                    if($totalCr[$i]>0){
                        if($totalCr[$i]!=$totalDr[$i]){SetMessage(125);$error=__LINE__;}
                    }else{SetMessage(124);$error=__LINE__;}
                }
                if(empty($vDatas)){$error=__LINE__;SetMessage(124);}
                //$error=__LINE__; 
                if(!isset($error)){
                    $data=array(
                        'bID'       => $bID,
                        'vcID'      => $vcID,
                        //'refID'     => $refID,
                        'veTime'    => $acc_date,
                        'modifiedBy'=> UID,
                        'modifiedOn'=> TIME
                    );
                    if($refID!='voucher_id'){$data['refID']=$refID;}
                    $where=array('veID'=>$draft_no);
                    $update=$db->update($general->table(59),$data,$where);
                    if($update==true){
                        //                        print_r($vDatas);
                        foreach($vDatas as $vd){
                            if(isset($error)){break;}
                            $erp->arrayUserInfoAdd($vd);
                            $insert=$db->insert($general->table(60),$vd);
                            if($insert==false){SetMessage(66);$error=__LINE__;}
                        }
                    }else{$error=__LINE__;SetMessage(66);}
                    if(!isset($error)){
                        $where=array('veID'=>$draft_no);
                        $delete=$db->delete($general->table(69),$where);
                        if($delete==false){$error=__LINE__;SetMessage(66);}
                    }
                }
            }
            else{
                $newVoucher=$erp->accNewVoucherCreate($bID,$vcID,$refID,$acc_date,$lg,$pms,$prs,$dr,$cr,'No','No');
                if($newVoucher==false){$error=__LINE__;}
            }
            if(!isset($error)){
                $i=0;
                foreach($lg as $lID){
                    $cDr=intval($dr[$i]);
                    $cCr=intval($cr[$i]);
                    $l=$erp->accLedgerInfoByID($lID);
                    if($l['caID']==CHART_OF_ACCOUNT_PAYABLE&&$cDr>0){
                        $currentPay=$cDr;
                        $sup=$erp->supplierInfoBylCode($l['lCode']);
                        if(!empty($sup)){
                            $purchasePay=$erp->purchasePayment($currentPay,$sup['supID']);
                            if($purchasePay==false){$error=__LINE__;SetMessage(66);}
                        }else{$error=__LINE__; }
                    }
                    elseif($l['caID']==CHART_OF_ACCOUNT_RECEIVABLE&&$cCr>0){
                        $currentPay=$cCr;
                        $c=$erp->customerInfoBylCode($l['lCode']);
                        if(!empty($c)){
                            $salePay=$erp->salePayment($currentPay,$c['cID']);
                            if($salePay==false){$error=__LINE__;SetMessage(66);}
                        }
                    }
                    $i++;
                }
                if(!isset($error)){
                    if(isset($cna)){
                        $data=array('status'=>1);
                        $where=array('cnaID'=>$cnaID);
                        $update=$db->update($general->table(71),$data,$where);
                        if($update==false){$error=__LINE__;SetMessage(66);}
                    }
                }
            }
        }
        if(isset($trStart)){
            //if(!isset($error)){$error=__LINE__;}
            if(!isset($error)){
                $ac='COMMIT';
                $np=1;
                if($save_type=='draft'){
                    SetMessage(126,'Save');
                }
                else{
                    SetMessage(126,'Post');
                }
            }else{$ac='ROLLBACK';}
            mysqli_query($GLOBALS['connection'],$ac);
        }
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(!isset($veID))$veID='none';
    if(!isset($veCode))$veCode='';
    if(isset($np)){echo 's|'.$veID.'**'.$veCode.'|';}else{echo 'e|'.$veID.'**'.$veCode.'|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
