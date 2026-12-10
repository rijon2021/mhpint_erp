<?php
    $type=$_GET['specialvoucher'];
    $lID            = intval($_GET['ledger']);
    $bID            = intval($_GET['acc_branch']);
    $pmID           = intval($_GET['jvc_pm']);
    $amount         = floatval($_GET['jve_amount']);
    $acc_date       = strtotime($_GET['acc_date']);
    $particulars= $_GET['jve_particulars'];
    $l=$db->get_rowData($general->table(64),'lID',$lID);
    if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
    $b=$erp->branchInfoByID($bID);
    if(empty($b)){SetMessage(63,'Branch');;$error=__LINE__;}
    else{if($l['bID']!=$bID){SetMessage(63,'Ledger');$error=__LINE__;}}
    $pm=$db->get_rowData($general->table(67),'pmID',$pmID);
    if(empty($pm)){SetMessage(63,'Payment Mode'.$pmID);$error=__LINE__;}
    elseif($amount<=0){SetMessage(63,'Amound');$error=__LINE__;}
    if(!isset($error)){
        if($type=='r'){
            $lg=array($lID,$b['bCashLedger']);
            $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_CREDIT,$amount,$particulars,ACCOUNT_CASH_BALANCE_PMID);
            //print_r($nvInfo);
            $trStart=$db->transactionStart();
            $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_RECEIVE_VCID,$particulars,$acc_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'','No');
            if($newVoucher==true){
                if($l['caID']==CHART_OF_ACCOUNT_RECEIVABLE){
                    $c=$erp->customerInfoBylCode($l['lCode']);
                    if(!empty($c)){
                        $salePay=$erp->salePayment($amount,$c['cID']);
                        if($salePay==false){$error=__LINE__;SetMessage(66);}
                    }
                }   
            }else{SetMessage(66);$error=__LINE__;}
            if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}$db->runQuery($ac);
        }
        else if($type=='p'){
            $lg=array($lID,$b['bCashLedger']);
            $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_DEBIT,$amount,$particulars,ACCOUNT_CASH_BALANCE_PMID);
            $trStart=$db->transactionStart();
            $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_PAYMENT_VCID,$particulars,$acc_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'','No');
            if($newVoucher==true){
                if($l['caID']==CHART_OF_ACCOUNT_PAYABLE){
                    $sup=$erp->supplierInfoBylCode($l['lCode']);
                    if(!empty($sup)){
                        $purchasePay=$erp->purchasePayment($amount,$sup['supID']);
                        if($purchasePay==false){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__; }
                }
            }else{SetMessage(66);$error=__LINE__;}
            //$error=__LINE__;
            if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}$db->runQuery($ac);
        }
        else{$error=__LINE__;}
    }
    else{
    }
    if(!isset($error)){
        echo 's|';
        SetMessage(126,'Post');
    }
    else{
        echo 'e|';
    }   
    show_msg();
    echo '<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>';
?>
