<?php
    $inv_number = $_GET['sales_pay_submit'];
    $due        = $_GET['due_amount'];
    $currentPay = $_GET['pay_amount'];

    if($due<$currentPay){SetMessage(42);$error=__LINE__;}
    if($due<1){SetMessage(42);$error=__LINE__;}

    $trStart=$db->transactionStart();
    if(!isset($error)){
        $s=$db->getRowData($general->table(30)," where invoiceNumber='".$inv_number."'");

        $cPayable=$s['netAmount']-$s['sPay'];
        if($cPayable>0){
            $data=array('sPay'=> $s['sPay']+$currentPay);

            $where=array('sID'=>$s['sID']);
            $update=$db->update($general->table(30),$data,$where);
            if($update==false){$error=__LINE__;SetMessage(66);}
        }

        if($update==false){$error=__LINE__;SetMessage(66);}
        else{
            $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
            $bID= $s['bID'];
            $b=$erp->branchInfoByID($bID);

            $sl=$erp->accLedgerInfoBycode($c['lCode']);
            $ledgerBanalce=$erp->accLedgerBalanceByID($sl['lID']);

            $particulars = $inv_number.','.$c['cCompanyName'];
            $lg=array($sl['lID'],$b['bCashLedger']);
            $billing_date= TODAY_TIME;

            $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_CREDIT,$currentPay,$particulars,ACCOUNT_CASH_BALANCE_PMID);
            $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_SALSE_VCID,$inv_number,$billing_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_SALE_CASH_PAY,$s['sID']);

            if($newVoucher==false){SetMessage(66);$error=__LINE__;}

        }
    }

    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        $db->runQuery($ac);
    }

    if(!isset($error)){
        echo 's|';
        SetMessage(226);
    }else{
        echo 'e|';
        SetMessage(66);
    }
    show_msg();

?>

