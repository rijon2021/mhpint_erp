<?php
    $bID        =$_POST['new_adjust'];
    $adj_date   =strtotime($_POST['adj_date']);if($adj_date<1)$adj_date=TODAY_TIME;
    $pbStatus   =$db->modulePermission(60,'bID');
    //    $adj_ref    =intval($_GET['adj_ref']);
    $adj_remarks=$_POST['adj_remarks'];
    $adj_mode   =intval($_POST['adj_mode']);

    $adj_qty    =$_POST['adj_qty'];
    $adj_p_pid  =$_POST['iId'];      
    $adj_p_pid  =explode(',',$adj_p_pid);
    $adj_qty_a  =explode(',',$adj_qty);
    $adj_remarks_a=explode(',',$adj_remarks);      

    $b=$erp->branchInfoByID($bID);
                   
    $i=0;
    $lc=$db->maxID($general->table(9),'anID');
    $lc++;  
    foreach($adj_p_pid as $pID){
        $pID=intval($pID);
        $adj_qty        = intval($adj_qty_a[$i]);
        $adj_remarks    = $adj_remarks_a[$i];


        if(empty($b)){SetMessage(63,'Branch.');$error=__LINE__;}
        elseif(!in_array($bID,$pbStatus)){$error=__LINE__;SetMessage(146,'adjust for this branch.');}
        $p=$erp->productInfoByID($pID);
        if(empty($p)){SetMessage(63,'Product.');$error=__LINE__;}
        if($adj_qty<1){SetMessage(63,'Invalid product quantity.');$error=__LINE__;}
        if($adj_mode!=PRODUCT_STOCK_IN&&$adj_mode!=PRODUCT_STOCK_OUT){SetMessage(63,'Transfer Mode.');$error=__LINE__;}
        else if($adj_mode==PRODUCT_STOCK_OUT){
            $cStock=$erp->productStockByID($pID,$bID);
            if($cStock<$adj_qty){if($db->permission(46,$bID)==false){
                SetMessage(70,$p['pName'],$cStock,$adj_qty);$error=__LINE__;}
            }
        }
        if(!isset($error)){
            $comData = array('pID'=>$pID,'bID'=>$bID);
            $comWhere = 'where pID='.$pID.' and bID='.$bID;
            //check stock
            $trStart=$db->transactionStart();
            $voucherID=$b['bInvPrf'].'-ADINV'.str_pad($lc,5,0,STR_PAD_LEFT);
            $data=array(
                'voucherID' => $voucherID,
                'anRemarks' => $adj_remarks,
                'anMode'    => $adj_mode,
                'createdBy' => UID,
                'createdOn' => TIME
            );
            $anID=$db->insert($general->table(9),$data,'getId');
            if($anID){
                $stData = $db->getRowData($general->table(13),$comWhere);
                if(empty($stData)){
                    $insert = $db->insert($general->table(13),$comData);
                    if($insert==false){$error=__LINE__;}
                    $stData = $db->getRowData($general->table(13),$comWhere);
                    if(empty($stData)){$error=__LINE__;}
                }
                if($adj_mode==PRODUCT_STOCK_OUT){$cQ = $stData['currentQuantity']-$adj_qty;}
                else{$cQ = $stData['currentQuantity']+$adj_qty;}
                //update stock

                $stUp = $erp->productStockUpdate($stData['currentQuantity'],$cQ,$comData);
                if($stUp==true){
                    $stockLog = $erp->productStockLogCreate($pID,$bID,$adj_mode,$anID,$adj_qty,$adj_date,$adj_date);
                    //var_dump($stockLog);
                    if($stockLog==true){$np=1;SetMessage(115);}else{$error=__LINE__;}
                }else{$error=__LINE__;}
            }else{$error=__LINE__;SetMessage(66);}
        }
        if(isset($trStart)){
            if(isset($np)&&!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
            mysqli_query($GLOBALS['connection'],$ac);
        }
        if(isset($np)){echo 's|';}else{echo 'e|';}
        show_msg();
        $i++;
    }
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
