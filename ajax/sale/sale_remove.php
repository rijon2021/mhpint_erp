<?php
    $dStatus=$db->permission(57,'bID');
    $minusSaleStatus=$db->permission(46,'bID');
    $invoiceNumber=$_GET['sale_remove'];
    $s=$db->get_rowData($general->table(30),'invoiceNumber',$invoiceNumber);
    if(empty($s)){SetMessage(63,'Sale Remove Request.');$error=__LINE__;}
    else{
        $sID=$s['sID'];
        if(!in_array($s['bID'],$dStatus)){SetMessage(145);$error=__LINE__;}
    }
    if(!isset($error)){
        $trStart=$db->transactionStart();
        $vchArray=array(VE_TYPE_SALE_EDIT,VE_TYPE_SALE_CASH_PAY,VE_TYPE_SALE);
        foreach($vchArray as $vch){
            $vouchers=$db->selectAll($general->table(59),'where veType='.$vch.' and veRef='.$sID);
            if(!empty($vouchers)){
                foreach($vouchers as $v){
                    $veR=$erp->voucherRemove($v['veID'],VE_SALE_REMOVE);
                    if($veR==false){$error=__LINE__;SetMessage(66);break;}
                }
            }
            if(isset($error)){break;}
        }
        $data=$s;
        $data['deleteBy']=UID;
        $data['deleteOn']=TIME;
        $insert=$db->insert($general->table(152),$data);
        if($insert){
            $saleDetails=$db->selectAll($general->table(31),'where sID='.$sID);
            if(!empty($saleDetails)){
                foreach($saleDetails as $data){
                    $insert=$db->insert($general->table(153),$data);
                    if($insert===false){$error=__LINE__;SetMessage(66);break;}
                }
            }
        }else{$error=__LINE__;SetMessage(66);}
    }
    if(!isset($error)){
        $stchArray=array(PRODUCT_ST_CH_BY_SELL_EDIT,PRODUCT_ST_CH_BY_SELL);
        foreach($stchArray as $stch){
            $chProducts=$db->selectAll($general->table(33),'where changeType='.$stch.' and refID='.$sID);
            if(!empty($chProducts)){
                foreach($chProducts as $psl){
                    $pslr=$erp->productStockLogRemove($psl,$minusSaleStatus);
                    if($pslr==false){$error=__LINE__;SetMessage(66);break;}
                }
            }
            if(isset($error)){break;}
        }
    }
    if(!isset($error)){
        $srs=$db->selectAll($general->table(34),'where sID='.$sID);
        if(!empty($srs)){
            foreach($srs as $sr){
                $vouchers=$db->selectAll($general->table(59),'where veType='.VE_TYPE_SALE_RETURN.' and veRef='.$sr['srID']);
                if(!empty($vouchers)){
                    foreach($vouchers as $v){
                        $veR=$erp->voucherRemove($v['veID'],VE_SALE_RETURN_REMOVE);
                        if($veR==false){$error=__LINE__;SetMessage(66);break;}
                    }
                }
            }
            $chProducts=$db->selectAll($general->table(33),'where changeType='.PRODUCT_ST_CH_BY_SELL_RETURN.' and refID='.$sr['srID']);
            if(!empty($chProducts)){
                foreach($chProducts as $psl){
                    $pslr=$erp->productStockLogRemove($psl,$minusSaleStatus);
                    if($pslr==false){$error=__LINE__;SetMessage(66);break;}
                }
            }
        }
    }
    if(!isset($error)){
        $where=array('sID'=>$s['sID']);
        $delete=$db->delete($general->table(30),$where);
        if($delete==false){$error=__LINE__;SetMessage(66);}
    }
    //    $error=__LINE__; 
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){
            $ac='COMMIT';
            SetMessage(150,$s['invoiceNumber']);
        }else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'],$ac);
    }
    if(!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
