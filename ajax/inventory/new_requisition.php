<?php
    //echo 's|';
//    $error=__LINE__;

    $sell_p_pid         = $_GET["sell_p_pid"];
    $sell_p_inv_qty     = $_GET["sell_p_inv_qty"];
    $sell_p_un_prc      = $_GET["sell_p_un_prc"];
    $sale_remarks       = $_GET["sale_remarks"];
    $supID              = intval($_GET["supplier_id"]);
    $bID                = intval($_GET["sale_branch"]);
    $requisition_id     = $_GET["requisition_id"];
    $requisition_date   = strtotime($_GET['requisition_date']);if($requisition_date<100)$requisition_date=TODAY_TIME;
    if(empty($requisition_id)){SetMessage(112);$error=__LINE__;}
    else if($db->check_available($general->table(73),"where requisitionID='".$requisition_id."'")==false){SetMessage(142);$error=__LINE__;}

        $b=$erp->branchInfoByID($bID);
    if(!empty($b)){
        if($supID==0){SetMessage(array(36,'Supplier'));$error=__LINE__;}
        else{
            $sup = $db->get_rowData($general->table(6),'supID',$supID);
            if(empty($sup)){SetMessage(40);$error=__LINE__;}
            elseif($sup['bID']!=$bID){SetMessage(40);$error=__LINE__;}
        }
    }else{SetMessage(array(63,'Branch'));$error=__LINE__;}

    if(!isset($error)){
        $sell_p_pid     = explode(',',$sell_p_pid);
        $sell_p_inv_qty = explode(',',$sell_p_inv_qty);
        $sell_p_un_prc  = explode(',',$sell_p_un_prc);
        $cp = array();
        $products       = array();
        foreach($sell_p_pid as $i=>$pr){
            $pr         = intval($pr);
            $inv_qnt    = intval($sell_p_inv_qty[$i]);
            $unit_price = intval($sell_p_un_prc[$i]);
            $p=$db->get_rowData($general->table(8),'pID',$pr);
            if(!empty($p)){
                if(in_array($pr,$cp)){SetMessage(69,$p['pName']);$error=__LINE__;}
                if(!isset($error)){
                    $cp[]=$pr;
                    $products[$pr]= array(
                        'pID'           => $pr,
                        'quantity'      => $inv_qnt,
                        'unitPrice'     => $unit_price,
                        'uID'           => UID,
                        'sdTime'        => TIME
                    );
                }
            }
        }
        if(empty($products)){SetMessage(108);$error=__LINE__;}
        if(!isset($error)){
            $netSell = 0;
            if(!empty($products)){
                foreach($products as $p){
                    $subTotal=$p['quantity']*$p['unitPrice'];
                    $netSell+=$subTotal;
                }
            }
        }
        if(!isset($error)){
            $trStart=$db->transactionStart();
            $data = array(
                'requisitionID'     => $requisition_id,
                'bID'               => $bID,
                'supID'             => $supID,
                'requisitionDate'   => $requisition_date,
                'netAmount'         => $netSell,
                'remarks'           => $sale_remarks
            );
            $erp->arrayUserInfoAdd($data);
            $rqID=$db->insert($general->table(73),$data,'getId');
            if($rqID){
                foreach($products as $p){
                    $p['rqID']=$rqID;
                    $insert=$db->insert($general->table(74),$p);
                    if(!$insert){break;SetMessage(66);$error=__LINE__;}
                }
                if(!isset($error)){$np=1;SetMessage(143);}
            }else{$error=__LINE__;SetMessage(66);}
        }
    }
    //if(!isset($error)){$error=__LINE__;}
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}mysqli_query($GLOBALS['connection'], $ac);
    }
    if(isset($np)&&!isset($error)){echo 's|'.$rqID.'|';}else{echo 'e|none|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
