<?php
    $pbStatus   = $db->permission(18,'bID');
    $dStatus    = $db->permission(48,'bID');
    $cnaID      = intval($_GET['cna_id']);
    $bID        = intval($_GET['cheque_n_advance']);
    $lID        = intval($_GET['acc_ladger']);
    $chType     = intval($_GET['ch_type']);
    $chFor      = intval($_GET['ch_for']);
    $chRDate    = strtotime($_GET['ch_r_date']);
    $chPDate    = strtotime($_GET['ch_p_date']);
    $chAmount   = floatval($_GET['ch_amount']);
    $chRef      = $_GET['ch_ref'];
    $chRemarks  = $_GET['ch_remarks'];

    if(!in_array($bID,$pbStatus)){$error=__LINE__;SetMessage(63,'Branch');}
    else{
        $l=$erp->accLedgerInfoByID($lID);
        if(empty($l)){$error=__LINE__;SetMessage(63,'Ledger');}
        elseif($l['bID']!=$bID){$error=__LINE__;SetMessage(63,'Ledger');}
    }
    if($chAmount<=0){$error=__LINE__;SetMessage(63,'Amount');}
    if($cnaID!=0){
        $cna=$db->get_rowData($general->table(71),'cnaID',$cnaID);
        if(empty($cna)){$error=__LINE__;SetMessage(37,'Cheque and Advance');}
        elseif($cna['bID']!=$bID){$error=__LINE__;SetMessage(37,'Cheque and Advance');}
    }
    if(!isset($error)){
        $data=array(
            'bID'           => $bID,
            'lID'           => $lID,
            'caType'        => $chType,
            'caFor'         => $chFor,
            'caRef'         => $chRef,
            'caReciveDate'  => $chRDate,
            'caPostDate'    => $chPDate,
            'caAmount'      => $chAmount,
            'caRemarks'     => $chRemarks
        );
        if($cnaID!=0){
            $where=array('cnaID'=>$cnaID);
            $update=$db->update($general->table(71),$data,$where);
            if(!$update){$error=__LINE__;SetMessage(66);}
        }
        else{
            $cnaID=$db->insert($general->table(71),$data,'getId');
            if($cnaID==false){$error=__LINE__;SetMessage();}
        }
        if(!isset($error)){
            echo 's|';
            if($chFor==ACCOUNT_CH_N_ADVANCE_FOR_DUE){
                $due=$chAmount;
                $advance=0;
                $tota=$chAmount;
            }
            else{
                $due=0;
                $advance=$chAmount;
                $tota=$chAmount;
            }
            if($chPDate==TODAY_TIME){
                                $bgcolor=' style="background-color:#FFD9A0;"';
                            }
                            else{
                                $bgcolor='';
                            }
        ?>
        <tr<?=$bgcolor?> id="ch_inve_tr<?=$cnaID?>">
            <td>
                <span class="tr_sl_no"></span>
                <input type="hidden" class="ch_amount" value="<?=(float)$chAmount?>"> 
                <input type="hidden" class="cna_id" value="<?=$cnaID?>"> 
                <input type="hidden" class="cna_branch" value="<?=$bID?>">
                <input type="hidden" class="cna_ledger" value="<?=$lID?>">
                <input type="hidden" class="cna_chart" value="<?=$l['caID']?>">
            </td>
            <td class="ch_r_date"><?=$general->make_date($chRDate,'d')?></td>
            <td class="ch_p_date"><?=$general->make_date($chPDate,'d')?></td>
            <td class="ch_ch_no"><?=$chRef?></td>
            <td><?=($chFor==ACCOUNT_CH_N_ADVANCE_FOR_DUE)?'Due':'Advance'?></td>
            <td><?=$l['lTitle']?></td>
            <td class="amount_td"><?=number_format($due,2)?></td>
            <td class="amount_td"><?=number_format($advance,2)?></td>
            <td class="amount_td"><?=number_format($tota,2)?></td>
            <td class="ch_remarks"><?=$chRemarks?></td>
            <td><a href="javascript:void()" onclick="chSelectForPost('<?=$cnaID?>');"><img src="images/sic.png"></a></td>
            <td>
                <?php
                    if(in_array($bID,$dStatus)){
                    ?><a href="javascript:void()" onclick="chRemove('<?=$c['cnaID']?>');"><img src="images/del.png"></a><?php
                    }else{echo '&nbsp;';}
                ?>
            </td>
        </tr>
        <?php
        }
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
?>|<?php show_msg();?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>