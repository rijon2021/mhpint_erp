<?php
    $dStatus    = $db->permission(48,'bID');
    $cnaID=intval($_GET['cheque_n_advance_remove']);
    $cna=$db->get_rowData($general->table(71),'cnaID',$cnaID);
    if(!empty($cna)){
        if(in_array($cna['bID'],$dStatus)){
            $where=array('cnaID'=>$cnaID);
            $delete=$db->delete($general->table(71),$where);
            if($delete==false){$error=__LINE__;SetMessage(66);}
        }else{SetMessage(145);$error=__LINE__;}
    }else{SetMessage(63,'Cheque and Advance Register Remove request.');$error=__LINE__;}
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
