<?php
    $dStatus=$db->permission(57,'bID');
    $quotationID=$_GET['sale_quotation_Remove'];

    $s=$db->get_rowData($general->table(49),'quotationID',$quotationID);
    if(empty($s)){SetMessage(63,'Sale Quotation Remove Request.');$error=__LINE__;}    
    else{
        $sID=$s['sqID'];
        if(!in_array($s['bID'],$dStatus)){SetMessage(145);$error=__LINE__;}
    }
    if(!isset($error)){
        $where=array('sqID'=>$s['sqID']);
        $delete=$db->delete($general->table(49),$where);
        if($delete==false){$error=__LINE__;SetMessage(66);}
        else{
            SetMessage(150,$s['quotationID']);
        }
    }
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?>
<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>

