<?php
    $dStatus        =$db->permission(58,'bID');
    $minusSaleStatus=$db->permission(46,'bID');
    $invoiceNumber  =$_GET['purchase_remove'];
    $pur=$db->get_rowData($general->table(15),'invoiceNumber',$invoiceNumber);
    if(empty($pur)){SetMessage(63,'Purchase Invoice Remove Request.');$error=__LINE__;}
    else{
        $purID=$pur['purID'];
        if(!in_array($pur['bID'],$dStatus)){SetMessage(145);$error=__LINE__;}
    }
    if(!isset($error)){
        $trStart=$db->transactionStart();

        $data=$pur;
        $data['deleteBy']=UID;
        $data['deleteOn']=TIME;
        $insert=$db->insert($general->table(154),$data);
        if($insert){
            $purData=$db->selectAll($general->table(16),'where purID='.$purID);
            if(!empty($purData)){
                foreach($purData as $data){
                    $insert=$db->insert($general->table(155),$data);
                    if($insert==false){$error=__LINE__;SetMessage(66);break;}
                }
            }
        }else{$error=__LINE__;SetMessage(66);}

        $vchArray=array(VE_TYPE_PURCHASE,VE_TYPE_PURCHASE_EDIT);
        foreach($vchArray as $vch){
            $vouchers=$db->selectAll($general->table(59),'where veType='.$vch.' and veRef='.$purID);
            if(!empty($vouchers)){
                foreach($vouchers as $v){
                    $veR=$erp->voucherRemove($v['veID'],VE_PURCHASE_REMOVE);
                    if($veR==false){$error=__LINE__;SetMessage(66);break;}
                }
            }
            if(isset($error)){break;}
        }
    }
    if(!isset($error)){
        $stchArray=array(PRODUCT_ST_CH_BY_PURCHASE_EDIT,PRODUCT_ST_CH_BY_PURCHASE);
        foreach($stchArray as $stch){
            $chProducts=$db->selectAll($general->table(33),'where changeType='.$stch.' and refID='.$purID);
            if(!empty($chProducts)){
                foreach($chProducts as $psl){
                    $pslr=$erp->productStockLogRemove($psl,$minusSaleStatus);
                    if($pslr==false){$error=__LINE__;SetMessage(66);}
                }
            }
        }
    }
    if(!isset($error)){
        $srs=$db->selectAll($general->table(38),'where purID='.$purID);
        if(!empty($srs)){
            foreach($srs as $sr){
                $vouchers=$db->selectAll($general->table(59),'where veType='.VE_TYPE_PURCHASE_RETURN.' and veRef='.$sr['prID']);
                if(!empty($vouchers)){
                    foreach($vouchers as $v){
                        $veR=$erp->voucherRemove($v['veID'],VE_PURCHASE_RETURN_REMOVE);
                        if($veR==false){$error=__LINE__;SetMessage(66);break;}
                    }
                }
            }
            $chProducts=$db->selectAll($general->table(33),'where changeType='.PRODUCT_ST_CH_BY_PURCHASE_RETURN.' and refID='.$sr['prID']);
            if(!empty($chProducts)){
                foreach($chProducts as $psl){
                    $pslr=$erp->productStockLogRemove($psl,$minusSaleStatus);
                    if($pslr==false){$error=__LINE__;SetMessage(66);}
                }
            }
        }
    }
    if(!isset($error)){
        $where=array('purID'=>$purID);
        $delete=$db->delete($general->table(15),$where);
        if($delete==false){$error=__LINE__;SetMessage(66);}
    }
//    print_r($db->selectAll($general->table(155)));
//            $error=__LINE__; 
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){
            $ac='COMMIT';
            SetMessage(150,$pur['invoiceNumber']);
        }else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'],$ac);
    }
    
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
