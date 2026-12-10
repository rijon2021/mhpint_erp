<?php
    $dStatus=$db->permission(51,'bID');
    $veCode=$_GET['voucher_remove'];
    $v=$erp->accVoucherInfoBycode($veCode);
    if(empty($v)){SetMessage(63,'Voucher Remove Request.');$error=__LINE__;}
    else{
        if(!in_array($v['bID'],$dStatus)){SetMessage(145);$error=__LINE__;}
        else{
            $vc=$db->get_rowData($general->table(65),'vcID',$v['vcID']);
            if($vc['vcOnlySystem']==1){$error=__LINE__;SetMessage(149);}
        }
    }
    if(!isset($error)){
        $vRemove=$erp->voucherRemove($v['veID'],VE_MANUAL_REMOVE,'Yes');
        if($vRemove==false){$error=__LINE__;SetMessage(66);}
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
