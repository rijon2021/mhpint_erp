<?php
$lID            = intval($_GET['finange_jve_create_tr']);
$bID            = intval($_GET['acc_branch']);
$pmID           = intval($_GET['jvc_pm']);
$acc_column_type= intval($_GET['acc_column_type']);
$amount         = floatval($_GET['jve_amount']);
$jve_particulars= $_GET['jve_particulars'];
$l=$db->get_rowData($general->table(64),'lID',$lID);
if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
$b=$erp->branchInfoByID($bID);
if(empty($b)){SetMessage(63,'Branch');;$error=__LINE__;}
else{if($l['bID']!=$bID){SetMessage(63,'Ledger');$error=__LINE__;}}
$pm=$db->get_rowData($general->table(67),'pmID',$pmID);
if(empty($pm)){SetMessage(63,'Payment Mode'.$pmID);$error=__LINE__;}
elseif($erp->accColumnValidityCheck($acc_column_type)==false){echo 'e|Invalid column type.';$error=__LINE__;}
elseif($amount<=0){SetMessage(63,'Amound');$error=__LINE__;}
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
                <input type="hidden" class="jve_tr_v_bt" value="<?=$acc_column_type?>">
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
else{
    echo 'e|';
    show_msg();
    echo '<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>';
}
?>
