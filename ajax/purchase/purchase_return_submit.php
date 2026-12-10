<?php
    $purID  = intval($_GET['purchase_return_submit']);
    $pur    = $db->get_rowData($general->table(15),'purID',$purID);
    if(empty($pur)){SetMessage(87);$error=__LINE__;}
    if(!isset($error)){
        $bID        = $pur['bID'];
        $b          = $erp->branchInfoByID($bID);
        $products   = $db->selectAll($general->table(105),'where purID='.$purID);
        $general->arrayIndexChange($products,'pID');
        $pIDs = $_GET['p'];
        $pIDs = explode(',',$pIDs);
        $rData = array();
        $returnAmount=0;
        $oldCheck = $db->selectAll($general->table(36),'where purID='.$purID.' group by pID','purID,sum(quantity) as quantity,pID');
        if(!empty($oldCheck))$general->arrayIndexChange($oldCheck,'pID');
        foreach($pIDs as $pID){
            if(array_key_exists($pID,$products)){
                $sd = $products[$pID];
                if(isset($oldCheck[$pID])){$cQty=$sd['invoiceQuantity']-$oldCheck[$pID]['quantity'];}
                else{$cQty=$sd['invoiceQuantity'];}

                $rQuantity      = intval($_GET['quantity_'.$pID]);
                $rRemarks       = $_GET['quantity_'.$pID];
                $pName          = $erp->productNameByID($pID);
                if($rQuantity>0){
                    if($rQuantity>$cQty){SetMessage(array(63,'product quantity for '.$pName));$error=__LINE__;}
                    $pStock = $erp->productStockByID($pID,$bID);
                    if($pStock<$rQuantity){
                        $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$bID);
                        if($minusSaleStatus==false){SetMessage(array(70,$pName,$pStock,$rQuantity));$error=__LINE__;}
                    }
                }
                if(!isset($error)){
                    if($rQuantity>0){
                        $rData[$pID] = array(
                            'purID'     => $purID,
                            'pID'       => $pID,
                            'quantity'  => $rQuantity,
                            'remarks'   => $rRemarks,
                            'createdBy' => UID,
                            'createdOn' => TIME
                        );
                        $returnAmount+=$rQuantity*$sd['unitPrice'];

                        //set unit cost part start
                        $pInfo=$erp->productInfoByID($pID);
                        $pCost=($products[$pID]['unitPrice']*(-$rQuantity));
                        $pPurchase=$pInfo['pPurchase']-$rQuantity;
                        $tPrice=$pInfo['tPrice']+$pCost;
                        if($pPurchase==0){$pUnitCost=0;}
                        elseif($tPrice==0){$pUnitCost=0;}
                        else{
                            $pUnitCost=round($tPrice/$pPurchase,4);
                        }
                        $dPriceInfo[$pID]=array(
                            'pPurchase' => $pPurchase,
                            'tPrice'    => $tPrice,
                            'pUnitCost' => $pUnitCost
                        );
                        //set unit cost part end
                    }
                }
            }
            else{SetMessage(83);$error=__LINE__;}
            if(isset($error)){break;}
        }

        if(!isset($error)){
            if(!empty($rData)){
                $minusDiscount=0;
                if($pur['discount']!=0){
                    $minusDiscount=$general->getRatio($pur['grandTotal'],$pur['discount'],$returnAmount);
                    $newAmount=$returnAmount-$minusDiscount;
                }
                else{$newAmount=$returnAmount;}
                
                $trStart=$db->transactionStart();

                $rInvNo=($db->maxID($general->table(38),'prID'))+1;
                $rInvNo=$b['bInvPrf'].'-PRINV'.str_pad($rInvNo,4,0,STR_PAD_LEFT);
                $data=array(
                    'purID'         => $purID,
                    'invoiceNumber' => $rInvNo,
                    'prDiscount'    => $minusDiscount
                );
                $erp->arrayUserInfoAdd($data);
                $prID=$db->insert($general->table(38),$data,'getId');
                if($prID!=false){
                    foreach($rData as $pID=>$d){
                        $d['prID']=$prID;
                        $insert=$db->insert($general->table(36),$d);
                        if($insert){
                            $pStock = $erp->productStockByID($d['pID'],$bID);
                            $crStock = $pStock-$d['quantity'];
                            $stUp = $erp->productStockUpdate($pStock,$crStock,array('pID'=>$d['pID'],'bID'=>$bID));
                            if($stUp==true){
                                $stUp==$erp->productStockLogCreate($pID,$bID,PRODUCT_ST_CH_BY_PURCHASE_RETURN,$prID,$d['quantity'],TODAY_TIME,TODAY_TIME);
                                if($stUp==false){$error=__LINE__;SetMessage(66);}
                            }
                        }else{$error=__LINE__;SetMessage(66);}
                    }
                }else{$error=__LINE__;SetMessage(66);}
                if(!isset($error)){
                    //set price 
                    foreach($dPriceInfo as $pID=>$dp){
                        $where=array('pID'=>$pID);
                        $update=$db->update($general->table(8),$dp,$where);
                        if($update==true){
                            $data=array(
                                'pID'           => $pID,
                                'pUnitCost'     => $dp['pUnitCost'],
                                'refID'         => $prID,
                                'createdBy'     => UID,
                                'pucChangeTime' => TIME
                            );
                            $insert = $db->insert($general->table(14),$data);
                            if($insert==false){$error=__LINE__;SetMessage(66);}
                        }else{$error=__LINE__;SetMessage(66);}
                    }   
                }
                if(!isset($error)){
                    //supplier ledger update
                    $sup=$erp->supplierInfoByID($pur['supID']);
                    $sl=$erp->accLedgerInfoBycode($sup['lCode']);
                    $lg=array($sl['lID'],$b['bPurLedger']);
                    $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_DEBIT,$newAmount,$pur['invoiceNumber'].', Return, '.$sup['supCompanyName']);
                    $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_PURCHASE_VCID,$pur['invoiceNumber'],TODAY_TIME,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_PURCHASE_RETURN,$prID);
                    if($newVoucher==true){
                        $due=$pur['payableAmount']-$pur['purPay'];
                        if($due>0){
                            if($due>$newAmount){
                                $data=array('purPay'=>$pur['purPay']+$newAmount);
                                $where=array('purID'=>$purID);
                                $update=$db->update($general->table(15),$data,$where);
                                if($update==false){$error=__LINE__;SetMessage(66);}
                            }
                            else{
                                $data=array('purPay'=>$pur['payableAmount']);
                                $where=array('purID'=>$purID);
                                $update=$db->update($general->table(15),$data,$where);
                                if($update==false){$error=__LINE__;SetMessage(66);}
                                $extAmount=$newAmount-$due;
                                $update=$erp->salePayment($extAmount,$pur['purID']);
                                if($update==false){$error=__LINE__;SetMessage(66);}
                            }
                        }
                        else{
                            //not have old due
                            $data=array('purPay'=>$pur['payableAmount']);
                            $where=array('purID'=>$purID);
                            $update=$db->update($general->table(15),$data,$where);
                            if($update==false){$error=__LINE__;SetMessage(66);}
                            $update=$erp->purchasePayment($newAmount,$pur['supID']);
                            if($update==false){$error=__LINE__;SetMessage(66);}

                        }
                    }else{SetMessage(66);$error=__LINE__;}
                    if(!isset($error)){
                        SetMessage(88);
                        $rs=1;
                    }
                }
            }else{SetMessage(86);$error=__LINE__;}
        }
    }
    //        if(!isset($error)){$error=__LINE__;}
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(63,'Error Line : '.$error);}}
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'], $ac);
    }
    if(isset($rs)&&!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?>
