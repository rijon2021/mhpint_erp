<?php
    $pID=intval($_GET['transfer_prd_stock']);
    $fbID=intval($_GET['trf_from_branch']);
    $tbID=intval($_GET['trf_to_branch']);
    $fStatus = $db->permission(35,'bID');
    $tStatus = $db->permission(36,'bID');
    if($pID!=0&&$tbID!=0&&$fbID!=0){
        if(!in_array($fbID,$fStatus)){$error=__LINE__;}
        if(!in_array($tbID,$tStatus)){$error=__LINE__;}
        $p=$erp->productInfoByID($pID);
        if(empty($p)){$error=__LINE__;}
    }else{$error=__LINE__;}
    if(!isset($error)){
        $fStock=$erp->productStockByID($pID,$fbID);
        $tStock=$erp->productStockByID($pID,$tbID);
    }
    if(!isset($error)){
        echo 's|'.$fStock.'|'.$tStock;
    }
    else{
        echo 'e|';
    }
?>
