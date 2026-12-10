<?php
    $pID = intval($_GET['iid']);
    $trf_date= strtotime($_GET['trf_date']);if($trf_date<1)$trf_date=TODAY_TIME;
    $trf_rq_date= strtotime($_GET['trf_rq_date']);if($trf_rq_date<1)$trf_rq_date=TODAY_TIME;
    $bID=intval($_GET['rsv_from_branch']);
    $rsv_remarks=$_GET['rsv_remarks'];
    $p = $db->get_rowData($general->table(101),'pID',$pID);
    if(empty($p)){SetMessage(63,'Product');$error=__LINE__;}
    $rsv_qty        = intval($_GET['rsv_qty']);
    if($rsv_qty<1){SetMessage(63,'Transfer quantity');$error=__LINE__;}
    $cStock=$erp->productStockByID($pID,$bID);
    if($cStock<$rsv_qty){SetMessage(70,$p['pName'],$cStock,$rsv_qty);$error=__LINE__;}
    if(!isset($error)){
        $comData    = array('pID'=>$pID,'bID'=>$bID);
        $comWhere   = 'where pID='.$pID.' and bID='.$bID;
        //check reserve stock
        mysqli_query($GLOBALS['connection'], 'SET AUTOCOMMIT=0;');mysqli_query($GLOBALS['connection'], 'START TRANSACTION;');$trStart=1;
        $stData = $db->getRowData($general->table(51),$comWhere);
        if(empty($stData)){
            $insert = $db->insert($general->table(51),$comData);
            if($insert==false){$error=__LINE__;}
            $stData = $db->getRowData($general->table(51),$comWhere);
            if(empty($stData)){$error=__LINE__;}
        }
        $cQ = $stData['currentQuantity']+$rsv_qty;
        //update reserve stock
        $stUp = $erp->productRsvStockUpdate($cQ,$comData);
        if($stUp==true){
            $srdID=$erp->productRsvDetailsCreate($pID,$bID,$trf_date,$trf_rq_date,$rsv_qty,UID,$rsv_remarks);
            if($srdID!==false){
                $rsvUp=$erp->productRsvStockLogCreate($srdID,PRODUCT_ST_CH_BY_RESERVE_IN,$rsv_qty,UID,$rsv_remarks);
                if($rsvUp==true){
                    $stData = $db->getRowData($general->table(13),$comWhere);
                    if(empty($stData)){$error=__LINE__;}
                    $cQ = $stData['currentQuantity']-$rsv_qty;
                    //update main stock
                    $stUp = $erp->productStockUpdate($stData['currentQuantity'],$cQ,$comData);
                    if($stUp==true){
                        $stockLog=$erp->productStockLogCreate($pID,$bID,PRODUCT_ST_CH_BY_RESERVE_IN,UID,$rsv_qty,$trf_rq_date,$trf_rq_date);
                        if($stockLog==true){$np=1;SetMessage(114);}
                    }else{$error=__LINE__;}
                }else{$error=__LINE__;}
            }else{$error=__LINE__;}
        }else{$error=__LINE__;}
    }
    if(isset($trStart)){
        if(isset($np)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(isset($np)){echo 's|';}else{echo 'e|'.@$error;}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>