<?php
    $srdID=intval($_GET['new_reserve_back']);
    $r=$db->get_rowData($general->table(111),'srdID',$srdID);
    if(empty($r)){SetMessage(63,'reserve back request');$error=__LINE__;}
    elseif($r['stockIn']<=$r['stockOut']){SetMessage(116);$error=__LINE__;}
    $rsv_back_qty=intval($_GET['rsv_back_qty']);
    $rsv_back_remarks=$_GET['rsv_back_remarks'];
    $availableQty=$r['stockIn']-$r['stockOut'];
    if($availableQty<$rsv_back_qty){SetMessage(117,$availableQty,$rsv_back_qty);$error=__LINE__;}
    if(!isset($error)){
        $pID=$r['pID'];
        $bID=$r['bID'];
        $comWhere = array('pID'=>$pID,'bID'=>$bID);
        $stOut = $r['stockOut']+$rsv_back_qty;
        $stData=$erp->productStockByID($pID,$bID);
        mysqli_query($GLOBALS['connection'], 'SET AUTOCOMMIT=0;');mysqli_query($GLOBALS['connection'], 'START TRANSACTION;');$trStart=1;
        $rStUp = $erp->productRsvDetailsUpdate($srdID,$stOut,$rsv_back_remarks);
        if($rStUp==true){
            $rstLogUp=$erp->productRsvStockLogCreate($srdID,PRODUCT_ST_CH_BY_RESERVE_OUT,$rsv_back_qty,UID,$rsv_back_remarks);
            if($rstLogUp==true){
                $rsvQty=$erp->productRsvStockByID($pID,$bID);
                $cStock=$rsvQty-$rsv_back_qty;
                $rsvUp=$erp->productRsvStockUpdate($cStock,$comWhere);
                if($rsvUp==true){
                    $pStock=$erp->productStockByID($pID,$bID);
                    $cQ=$pStock+$rsv_back_qty;
                    $pStUp=$erp->productStockUpdate($pStock,$cQ,$comWhere);
                    if($pStUp==true){
                        $pStLog=$erp->productStockLogCreate($pID,$bID,PRODUCT_ST_CH_BY_RESERVE_OUT,$srdID,$rsv_back_qty,TIME,TIME);
                        if($pStLog==true){$np=1;SetMessage(118);}else{SetMessage(66);$error=__LINE__;}
                    }else{SetMessage(66);$error=__LINE__;}
                }else{SetMessage(66);$error=__LINE__;}
            }else{SetMessage(66);$error=__LINE__;}
        }else{SetMessage(66);$error=__LINE__;}
    }
    if(isset($trStart)){if(isset($np)){$ac='COMMIT';}else{$ac='ROLLBACK';}mysqli_query($GLOBALS['connection'], $ac);}
    if(isset($np)){echo 's|';}else{echo 'e|'.@$error;}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
