<?php
    $branch         = $_GET['finance_b2b_create_tr'];
    $draft_no       = $_GET['draft_no'];
    $save_type      = $_GET['save_type'];
    $acc_ladger_f   = intval($_GET['acc_ladger_f']);
    $acc_ladger_t   = intval($_GET['acc_ladger_t']);
    $b2b_particular = $_GET['b2b_particular'];
    $acc_date       = $_GET['acc_date'];
    $jve_amount     = floatval($_GET['jve_amount']);

    if($draft_no!='none'){
//        $draft_no=intval($draft_no);
        $v=$db->get_rowData($general->table(69),'veID',$draft_no);
        if(empty($v)){$error=__LINE__;SetMessage(63,'Draft edit request');}
    }

    if(!isset($error)){
        $branch = explode(',',$branch);
        if(!isset($branch[0])){$error=__LINE__;SetMessage(134);}
        else{
            $b1=$erp->branchInfoByID(intval($branch[0]));
            if(empty($b1)){$error=__LINE__;SetMessage(134);}
            else{
                $b1l=$erp->accLedgerInfoByID($b1['bTransferLedger']);
                if(empty($b1l)){$error=__LINE__;SetMessage(129);}
            }
            $l1=$erp->accLedgerInfoByID($acc_ladger_f);
            if(empty($l1)){$error=__LINE__;SetMessage(136);}
            elseif($l1['bID']!=$b1['bID']){$error=__LINE__;SetMessage(136);}
            else{$ca1=$erp->accChartOfAccountsTitleByID($l1['caID']);}

        }
        if(!isset($branch[1])){$error=__LINE__;SetMessage(135);}
        else{
            $b2=$erp->branchInfoByID(intval($branch[1]));
            if(empty($b2)){$error=__LINE__;SetMessage(135);}
            else{
                $b2l=$erp->accLedgerInfoByID($b2['bTransferLedger']);
                if(empty($b2l)){$error=__LINE__;SetMessage(129);}
            }
            $l2=$erp->accLedgerInfoByID($acc_ladger_t);
            if(empty($l2)){$error=__LINE__;SetMessage(137);}
            elseif($l2['bID']!=$b2['bID']){$error=__LINE__;SetMessage(137);}
            else{$ca2=$erp->accChartOfAccountsTitleByID($l2['caID']);}
        }
        if($b1['bID']==$b2['bID']){$error=__LINE__;SetMessage(138);}
        if($jve_amount<=0){$error=__LINE__;SetMessage(63,'Transfer amount');}
    }
    if(!isset($error)){
        $ledgers=array($acc_ladger_f,$b1['bTransferLedger'],$acc_ladger_t,$b2['bTransferLedger']);
        $debits=array(0,$jve_amount,$jve_amount,0);
        $credits=array($jve_amount,0,0,$jve_amount);
        //$particulars=array($b2b_particular,$b2b_particular,$b2b_particular,$b2b_particular);
        $pms=array(ACCOUNT_CASH_BALANCE_PMID,ACCOUNT_CASH_BALANCE_PMID,ACCOUNT_CASH_BALANCE_PMID,ACCOUNT_CASH_BALANCE_PMID);
        $submitString='ajax/operation.php?finance_jve_submit=1&'.
        'save_type='.$save_type.
        '&acc_branch='.$b2['bID'].
        '&draft_no='.$draft_no.
        '&acc_date='.$acc_date.
        '&acc_v_type='.ACCOUNT_PAYMENT_VCID.
        '&acc_ref='.'voucher_id'.
        '&jve_tr_v_lg='.implode(',',$ledgers).
        '&jve_tr_s_pr='.urlencode($b2b_particular).
        '&jve_tr_v_pm='.implode(',',$pms).
        '&jve_tr_s_dr='.implode(',',$debits).
        '&jve_tr_s_cr='.implode(',',$credits);
        echo 's|'.$submitString.'|'.'';
        $bIDs=array($b1['bID'],$b1['bID'],$b2['bID'],$b2['bID']);
        $pm=$erp->accPMInfoByID(ACCOUNT_CASH_BALANCE_PMID);
        for($i=0;$i<4;$i++){
            $l=$erp->accLedgerInfoByID($ledgers[$i]);
        ?>
        <tr id="jve_inve_tr<?=$i?>" class="jve_tr">
            <td>
                <span class="tr_sl_no"><?=$i+1?></span>
            </td>
            <td class="jve_tr_s_ca"><?=$db->get_data($general->table(62),'caID',$l['caID'],'caTitle')?></td>
            <td class="jve_tr_s_lg"><?=$l['lTitle']?></td>
            <td class="jve_tr_s_pm"><?=$pm['pmTitle']?></td>
            <td class="jve_tr_s_pr"><?=$b2b_particular?></td>
            <td class="jve_tr_s_dr amount_td"><?=$debits[$i]?></td>
            <td class="jve_tr_s_cr amount_td"><?=$credits[$i]?></td>
        </tr>
        <?php
        }
    }
    else{
        if($_SERVER['SERVER_NAME']==LOCAL_SERVER_NAME){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
        echo 'e|';
        show_msg();
        echo '<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>';
    }
    $error=__LINE__; 
    if(!isset($error)){
        $pmr=$db->getRowData($general->table(68),'where pmID='.$pmID.' and bID='.$bID);
        if(!empty($pmr)){
            $nle=$erp->accLedgerInfoByID($pmr['lID']);
            echo 's|'.$nle['caID'].','.$pmr['lID'].'|';
        }
        else{
            echo 's|0,0|';
        }
        if($acc_column_type==ACCOUNT_COLUMN_TYPE_CREDIT){
            $dr=0;
            $cr=$amount;
        }
        else{
            $dr=$amount;
            $cr=0;
        }
    ?>
    <tr id="jve_inve_tr{CURRENT_SERIAL}" class="jve_tr">
        <td>
            <span class="tr_sl_no"></span>
            <div style="display: none;">
                <input type="hidden" class="jve_tr_v_b" value="<?=$bID?>">
                <input type="hidden" class="jve_tr_v_ca" value="<?=$l['caID']?>">
                <input type="hidden" class="jve_tr_v_lg" value="<?=$lID?>">
                <input type="hidden" class="jve_tr_v_pm" value="<?=$pmID?>">
            </div>
        </td>
        <td class="jve_tr_s_ca"><?=$db->get_data($general->table(62),'caID',$l['caID'],'caTitle')?></td>
        <td class="jve_tr_s_lg"><?=$l['lTitle']?></td>
        <td class="jve_tr_s_pm"><?=$pm['pmTitle']?></td>
        <td class="jve_tr_s_pr"><?=$jve_particulars?></td>
        <td class="jve_tr_s_dr amount_td"><?=$dr?></td>
        <td class="jve_tr_s_cr amount_td"><?=$cr?></td>
        <td><a href="javascript:void()" onclick="remove_row_by_id('jve_inve_tr{CURRENT_SERIAL}');jve_tr_total_drcr();">&#9746</a></td>
        <td><a href="javascript:void()" onclick="jve_tr_edit('jve_inve_tr{CURRENT_SERIAL}');">&#9997</a></td>
    </tr>
    <?php
    }

?>
