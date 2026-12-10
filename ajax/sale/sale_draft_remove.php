<?php
    $dStatus    = $db->permission(68,'bID');
    $sID=intval($_POST['sale_draft_remove']);
    $s=$db->get_rowData($general->table(47),'sID',$sID);
    if(empty($s)){$jArray['m']['e'][]='Invalid Draft remove request';}
    elseif(!in_array($s['bID'],$dStatus)){$jArray['m']['e'][]='You are not authorize to remove this.';}
    else{
        $where=array('sID'=>$sID);
        $delete=$db->delete($general->table(47),$where);
        if($delete){$jArray['m']['s'][]='Draft remove successfully.';$jArray['s']=1;}else{$jArray['m']['e'][]=m(66);}
    }
    header('Content-type: application/json');
    echo json_encode($jArray);
?>
