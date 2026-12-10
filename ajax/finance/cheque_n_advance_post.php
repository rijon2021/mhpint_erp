<?php
    $cnaID=intval($_GET['cheque_n_advance_post']);
    $c=$db->get_rowData($general->table(71),'cnaID',$cnaID);
    if(empty($c)){
        $error=__LINE__;SetMessage(63,'Check or advance post request');
    }
    else{
        $lID        = intval($_GET['ch_t_ladger_ch']);
        $dl=$erp->accLedgerInfoByID($lID);
        $bID=$c['bID'];
        $b=$erp->branchInfoByID($bID);
        if(empty($dl)){$error=__LINE__;SetMessage(63,'Debit Ledger');}
        elseif($dl['bID']!=$bID){$error=__LINE__;SetMessage(63,'Debit Ledger');}
        $chRDate    = strtotime($_GET['ch_r_date']);
        $chPDate    = strtotime($_GET['ch_p_date']);
        $chAmount   = floatval($_GET['ch_amount']);
        $chRef      = $_GET['ch_ref'];
        $chRemarks  = $_GET['ch_remarks'];
        if($chAmount<=0){$error=__LINE__;SetMessage(63,'Amount');}
        if($chRemarks==''){$error=__LINE__;SetMessage(111,'Remarks');}
        if($chRef==''){$error=__LINE__;SetMessage(111,'Cheque # &nbsp;');}
    }
    if(!isset($error)){
        
    }

?>|<?php show_msg();?>|<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>