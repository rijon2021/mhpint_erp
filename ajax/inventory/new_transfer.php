<?php
    $trf_date       = strtotime($_GET['trf_date']);
    $trf_from_branch= intval($_GET["trf_from_branch"]);
    $trf_to_branch  = intval($_GET["trf_to_branch"]);
    $trf_p_pid      = $_GET["trf_p_pid"];
    $trf_p_remarks  = $_GET["trf_p_remarks"];
    $trf_p_inv_qty  = $_GET["trf_p_inv_qty"];
    $trf_remarks    = $_GET["trf_remarks"];
    if($trf_from_branch==$trf_to_branch){SetMessage(98);$error=__LINE__;}
    else{
        $fBranch = $erp->branchInfoByID($trf_from_branch);
        $tBranch = $erp->branchInfoByID($trf_to_branch);
        if(empty($fBranch)){SetMessage(array(63,'From Branch'.$trf_from_branch));$error=__LINE__;}
        if(empty($tBranch)){SetMessage(array(63,'to Branch'));$error=__LINE__;}
    }
    if($trf_p_pid==''){SetMessage(97);$error=__LINE__;}
    if(!isset($error)){
        $trf_p_pid      = explode(',',$trf_p_pid);
        $trf_p_remarks  = explode(',',$trf_p_remarks);
        $trf_p_inv_qty  = explode(',',$trf_p_inv_qty);
        $cp = array();
        $products=array();
        $i=0;
        foreach($trf_p_pid as $pr){
            $pr=intval($pr);
            $inv_qnt = intval($trf_p_inv_qty[$i]);
            $inv_rem    = $trf_p_remarks[$i];
            $p=$db->get_rowData($general->table(8),'pID',$pr);
            if(!empty($p)){
                if($inv_qnt<1){SetMessage(array(99,$p['pName']));$error=__LINE__;}
                else{
                    $stock= $erp->productStockByID($pr,$trf_from_branch);
                    if(in_array($pr,$cp)){SetMessage(array(69,$p['pName']));$error=__LINE__;}
                    else{
                        if($stock<$inv_qnt){
                            $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$trf_from_branch);
                            if($minusSaleStatus==false){SetMessage(70,$p['pName'],$stock,$inv_qnt);$error=__LINE__;}
                        }
                        if(!isset($error)){
                            $cp[]=$pr;
                            $products[]= array(
                                'pID'       => $pr,
                                'quantity'  => $inv_qnt,
                                'remarks'   => $inv_rem
                            );
                        }
                    }
                }
            }
            $i++;
        }
        if(!isset($error)){if(empty($products)){SetMessage(102);$error=__LINE__;}}
        if(!isset($error)){
            $nt=$db->transactionStart();
            $data = array(
                'ptrDate'   => $trf_date,
                'ptrFbID'   => $trf_from_branch,
                'ptrTbID'   => $trf_to_branch,
                'ptrRemarks'=> $trf_remarks,
                'createdBy' => UID,
                'createdOn' => TIME,
                'modifiedBy'=> UID,
                'modifiedOn'=> TIME
            );
            $ptrID=$db->insert($general->table(42),$data,'getId');
            if($ptrID){
                $brInvPrf=$db->get_data($general->table(39),'bID',$trf_from_branch,'bInvPrf');
                $voucherID=$brInvPrf.'-VR1121-'.str_pad($ptrID,6,0,STR_PAD_LEFT);
                $data=array('voucherID'=>$voucherID);
                $where=array('ptrID'=>$ptrID);
                $update=$db->update($general->table(42),$data,$where);if($update==false){$error=__LINE__;}

                foreach($products as $p){
                    $p['ptrID']=$ptrID;
                    $insert=$db->insert($general->table(43),$p);
                    if($insert){
                        $pComWhere = 'where pID='.$p['pID'].' and bID='.$trf_to_branch;
                        $pComData = array('pID'=>$p['pID'],'bID'=>$trf_to_branch);

                        $tStock = $db->getRowData($general->table(13),'where pID='.$p['pID'].' and bID='.$trf_from_branch);
                        if(empty($tStock)){
                            $insert = $db->insert($general->table(13),array('pID'=>$p['pID'],'bID'=>$trf_from_branch));
                            if($insert==false){$error=__LINE__;}
                            $tStock = $db->getRowData($general->table(13),'where pID='.$p['pID'].' and bID='.$trf_from_branch);
                            if(empty($tStock)){$error=__LINE__;}
                        }
                        if(!isset($error)){
                            $fStock = $erp->productStockByID($p['pID'],$trf_from_branch);
                            $cQ = $fStock-$p['quantity'];


                            $stUp=$erp->productStockUpdate($fStock,$cQ,array('pID'=>$p['pID'],'bID'=>$trf_from_branch));
                            if($stUp==true){
                                $stockLog=$erp->productStockLogCreate($p['pID'],$trf_from_branch,PRODUCT_ST_CH_BY_TRANSFER_OUT,$ptrID,$p['quantity'],$trf_date,$trf_date);
                                if($stockLog==true){
                                    $tStock = $db->getRowData($general->table(13),$pComWhere);
                                    if(empty($tStock)){
                                        $insert = $db->insert($general->table(13),$pComData);
                                        if($insert==false){$error=__LINE__;}
                                        $tStock = $db->getRowData($general->table(13),$pComWhere);
                                        if(empty($tStock)){$error=__LINE__;}
                                    }
                                    $cQ = $tStock['currentQuantity']+$p['quantity'];
                                    $stUp = $erp->productStockUpdate($tStock['currentQuantity'],$cQ,$pComData);
                                    if($stUp==true){
                                        $stockLog=$erp->productStockLogCreate($p['pID'],$trf_to_branch,PRODUCT_ST_CH_BY_TRANSFER_IN,$ptrID,$p['quantity'],$trf_date,$trf_date);
                                        if($stockLog==false){$error=__LINE__;SetMessage(66);}
                                    }else{$error=__LINE__;SetMessage(66);}
                                }else{$error=__LINE__;SetMessage(66);}
                            }else{$error=__LINE__;SetMessage(66);}
                        }
                    }else{break;SetMessage(66);$error=__LINE__;}
                }
                if(!isset($error)){SetMessage(103);$np=1;}
            }else{$error=__LINE__;SetMessage(66);}
        }
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($nt)){
        $ac=(!isset($error))?'COMMIT':'ROLLBACK';
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(isset($np)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
<?php
    if(isset($voucherID)){echo '|'.$voucherID;}
?>