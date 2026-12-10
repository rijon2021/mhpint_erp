<?php
    $purID=intval($_GET['purchase_edit']);
    $pur=$db->get_rowData($general->table(15),'purID',$purID);
    if(empty($pur)){SetMessage(array(63,'purchase edit request.'));$error=__LINE__;}
    //        if(isset($np)){echo 's|';}else{echo 'e|';}
    if(!isset($error)){
        $bID=$pur['bID'];
        $b=$erp->branchInfoByID($bID);
        $order_date=strtotime($_GET['order_date']);if($order_date<0){$order_date=$pur['order_date'];}
        $received_date=strtotime($_GET['received_date']);if($received_date<0){$received_date=0;}$received_date=strtotime('+1 hour',$received_date);
        $pur_remarks= $_GET['pur_remarks'];
        //$supID = intval($_GET['supplier_id']);
        //        if($supID==0){SetMessage(36,'Supplier');$error=__LINE__;}
        //        else{
        //            $sup=$erp->supplierInfoByID($supID);
        //            if(empty($sup)){$error=__LINE__;SetMessage(63,'supplier');}
        //            elseif($sup['bID']!=$pur['bID']){$error=__LINE__;SetMessage(63,'supplier');}
        //        }
        $invoice_total = floatval($_GET['invoice_total']);
        if($invoice_total==0){SetMessage(41);$error=__LINE__;}
        $discount = floatval($_GET['discount']);
        $payableAmount = $invoice_total-$discount;
        if($payableAmount<=0){SetMessage(42);$error=__LINE__;}
        $p_pid          = $_GET['p_pid'];
        $sup_inv_no     = $_GET['sup_inv_no'];
        $p_inv_qunt     = $_GET['p_inv_qunt'];
        $p_unit_price   = $_GET['p_unit_price'];
    }
    if(!isset($error)){
        $p_pids         = explode(',',$p_pid);
        $p_inv_qunts    = explode(',',$p_inv_qunt);
        $p_unit_prices  = explode(',',$p_unit_price);
        $editProduct    = array();
        $i=0;
        $cp = array();
        $pPriceInfo=array();
        $dPriceInfo=array();
        foreach($p_pids as $pr){
            if(isset($error)){break;}
            $pr=intval($pr);
            if(!in_array($pr,$cp)){
                $p=$erp->productInfoByID($pr);
                if(!empty($p)){
                    $qu=intval($p_inv_qunts[$i]);
                    $tempPrice=floatval($p_unit_prices[$i]);
                    if($qu<1){SetMessage(array(74,$p['pName']));$error=__LINE__;}
                    if($tempPrice<=0){SetMessage(array(74,$p['pName']));$error=__LINE__;}
                    $cp[]=$pr;
                    $editProduct[$pr]= array(
                        'pID'               => $pr,
                        'invoiceQuantity'   => $p_inv_qunts[$i],
                        'unitPrice'         => $p_unit_prices[$i]
                    );
                }
                $i++;
            }else{SetMessage(44);$error=__LINE__;}
        }
        $pDetails=$db->selectAll($general->table(105),'where purID='.$purID);
        $general->arrayIndexChange($pDetails,'pID');
        $qch=$rmv=$nprd=array();
        foreach($pDetails as $k=>$pd){
            if(array_key_exists($k,$editProduct)){
                $qch[$k]=$editProduct[$k];
            }else{$rmv[$k]=$pDetails[$k];}

            $pInfo=$erp->productInfoByID($k);
            /*
            delete for old data
            unit price = $pd['unitPrice']
            quantity = -$pd['quantity']
            cost = (unit price * quantity)
            total quantity    = $pInfo['pPurchase']+(-$pd['quantity'])
            = $pInfo['pPurchase']-$pd['quantity']
            total cost = cost+$pInfo['tPrice']
            pUnitCost     =total cost/total quantity*/
            $pCost=($pd['unitPrice']*(-$pd['invoiceQuantity']));
            $pPurchase=$pInfo['pPurchase']-$pd['invoiceQuantity'];
            $tPrice=$pInfo['tPrice']+$pCost;
            if($pPurchase==0){$pUnitCost=0;}
            elseif($tPrice==0){$pUnitCost=0;}
            else{
                $pUnitCost=round($tPrice/$pPurchase,4);
            }
            $dPriceInfo[$pr]=array(
                'pPurchase' => $pPurchase,
                'tPrice'    => $tPrice,
                'pUnitCost' => $pUnitCost
            );
            $pCost=$editProduct[$k]['unitPrice']*$editProduct[$k]['invoiceQuantity'];
            $pPurchase=$pPurchase+$editProduct[$k]['invoiceQuantity'];
            $tPrice=$tPrice+$pCost;
            $pUnitCost=round($tPrice/$pPurchase,4);
            $pPriceInfo[$pr]=array(
                'pPurchase' => $pPurchase,
                'tPrice'    => $tPrice,
                'pUnitCost' => $pUnitCost
            );
        }
        foreach($editProduct as $k=>$pd){if(!array_key_exists($k,$pDetails)){
            $nprd[$k]=$k;
            $pInfo=$erp->productInfoByID($k);
            $pCost=$pd['unitPrice']*$pd['invoiceQuantity'];
            $pPurchase=$pInfo['pPurchase']+$pd['invoiceQuantity'];
            $tPrice=$pInfo['tPrice']+$pCost;
            $pUnitCost=round($tPrice/$pPurchase,4);
            $pPriceInfo[$pr]=array(
                'pPurchase' => $pPurchase,
                'tPrice'    => $tPrice,
                'pUnitCost' => $pUnitCost
            );
        }}
        $tmpProducts=$products=array();
        $totalPrice = 0;
        foreach($qch as $k=>$pr){
            $pc=0;
            if($qch[$k]['invoiceQuantity']!=$pDetails[$k]['invoiceQuantity']){
                $nq=$qch[$k]['invoiceQuantity']-$pDetails[$k]['invoiceQuantity'];
                $tmpProducts[$k]['invoiceQuantity']=$nq;
                $pc=1;
            }
            else{$tmpProducts[$k]['invoiceQuantity']=0;}
            if($qch[$k]['unitPrice']!=$pDetails[$k]['unitPrice']){
                $nq=$qch[$k]['unitPrice']-$pDetails[$k]['unitPrice'];
                $tmpProducts[$k]['unitPrice']=$nq;
                $pc=1;
            }
            else{$tmpProducts[$k]['unitPrice']=0;}
            if($pc==1){
                $products[$k]=array(
                    'purID'             => $purID,
                    'pID'               => $k,
                    'invoiceQuantity'   => $tmpProducts[$k]['invoiceQuantity'],
                    'unitPrice'         => $tmpProducts[$k]['unitPrice'],
                    'uID'               => UID,
                    'pdTime'            => TIME
                );
            }
        }
        foreach($rmv as $k=>$pr){
            $products[$k]=array(
                'purID'             => $purID,
                'pID'               => $k,
                'invoiceQuantity'   => -$pDetails[$k]['invoiceQuantity'],
                'unitPrice'         => -$pDetails[$k]['unitPrice'],
                'uID'               => UID,
                'pdTime'            => TIME
            );
        }
        foreach($nprd as $k=>$pr){
            $products[$k]=array(
                'purID'             => $purID,
                'pID'               => $k,
                'invoiceQuantity'   => $editProduct[$k]['invoiceQuantity'],
                'unitPrice'         => $editProduct[$k]['unitPrice'],
                'uID'               => UID,
                'pdTime'            => TIME
            );
        }

        //        $error=__LINE__;
        if(!isset($error)){
            $trStart=$db->transactionStart();
            foreach($products as $pProduct){
                if(isset($error)){break;}
                $comData = array(
                    'pID'=>$pProduct['pID'],
                    'bID'=>$bID
                );
                $comWhere = 'where pID='.$pProduct['pID'].' and bID='.$bID;
                $insert=$db->insert($general->table(16),$pProduct);
                if($insert){
                    if($pProduct['invoiceQuantity']!=0){
                    //Update product stock
                        $stData=$db->getRowData($general->table(13),$comWhere);
                        if(empty($stData)){
                            $insert=$db->insert($general->table(13),$comData);
                            if($insert==false){$error=__LINE__;SetMessage(66);}
                            $stData=$db->getRowData($general->table(13),$comWhere);
                            if(empty($stData)){$error=__LINE__;SetMessage(66);}
                        }
                        $cQ = $stData['currentQuantity']+$pProduct['invoiceQuantity'];
                        $stUp = $erp->productStockUpdate($stData['currentQuantity'],$cQ,$comData);
                        if($stUp==true){
                            $stockLog = $erp->productStockLogCreate($pProduct['pID'],$bID,PRODUCT_ST_CH_BY_PURCHASE_EDIT,$purID,$pProduct['invoiceQuantity'],$pur['orderDate'],$pur['receiveDate']);
                            if($stockLog==false){$error=__LINE__;SetMessage(66);}
                        }else{$error=__LINE__;SetMessage(66);}
                    }
                }else{$error=__LINE__;SetMessage(66);}
            }
            if(!isset($error)){
                //set price 
                foreach($dPriceInfo as $k=>$dp){
                    $where=array('pID'=>$k);
                    $update=$db->update($general->table(8),$dp,$where);
                    if($update==true){
                        $data=array(
                            'pID'           => $k,
                            'pUnitCost'     => $dp['pUnitCost'],
                            'refID'         => $purID,
                            'createdBy'     => UID,
                            'pucChangeTime' => TIME
                        );
                        $insert = $db->insert($general->table(14),$data);
                        if($insert==false){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__;SetMessage(66);}
                }
                foreach($pPriceInfo as $k=>$dp){
                    $where=array('pID'=>$k);
                    $update=$db->update($general->table(8),$dp,$where);
                    if($update==true){
                        $data=array(
                            'pID'           => $k,
                            'pUnitCost'     => $dp['pUnitCost'],
                            'refID'         => $purID,
                            'createdBy'     => UID,
                            'pucChangeTime' => TIME
                        );
                        $insert = $db->insert($general->table(14),$data);
                        if($insert==false){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__;SetMessage(66);}
                }
                // set price end
            }
            if(!isset($error)){
                $curAmount=$db->selectAll($general->table(105),'where purID='.$purID,'sum(amount) as amount');
                $curAmount=$curAmount[0]['amount'];
                $payableAmount = $curAmount-$discount;
                if($payableAmount<=0){SetMessage(42);$error=__LINE__;}
                else{
                    if($payableAmount<$pur['purPay']){
                        $newPurPayment=$pur['purPay']-$payableAmount;
                        $purPay=$payableAmount;
                    }else{
                        $purPay=$pur['purPay'];
                        $newPurPayment=0;
                    }
                }
                if(!isset($error)){
                    $changAmount=$payableAmount-$pur['payableAmount'];
                    $data=array(
                        //'supID'         => $supID,
                        'supInvNo'      => $sup_inv_no,
                        'orderDate'     => $order_date,
                        'receiveDate'   => $received_date,
                        'grandTotal'    => $curAmount,
                        'discount'      => $discount,
                        'payableAmount' => $payableAmount,
                        'purPay'        => $purPay,
                        'remarks'       => $pur_remarks,
                        'modifiedBy'    => UID,
                        'modifiedOn'    => TIME
                    );
                    $where=array('purID'=>$purID);
                    $update=$db->update($general->table(15),$data,$where);
                    if($update){
                        if($changAmount!=0){
                            $sup=$erp->supplierInfoByID($pur['supID']);
                            $sl=$erp->accLedgerInfoBycode($sup['lCode']);
                            if(empty($sl)){SetMessage(63,'supplier ledger ID');$error=__LINE__;}
                            $particulars = $pur['invoiceNumber'].', Invoice Edit, '.$sup['supCompanyName'];
                            $lg=array($sl['lID'],$b['bPurLedger']);
                            if($changAmount>0){
                                $act=ACCOUNT_COLUMN_TYPE_CREDIT;
                            }//Edit amount big to old sale amount
                            else{
                                $act=ACCOUNT_COLUMN_TYPE_DEBIT;
                                $changAmount=-$changAmount;
                            }//Edit amount small to old sale amount
                            $nvInfo=$erp->accNewOpeningVoucherInformationCreate($act,$changAmount,$particulars);
                            $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_PURCHASE_VCID,$pur['invoiceNumber'],$order_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_PURCHASE_EDIT,$purID);
                            if($newVoucher==false){$error=__LINE__;SetMessage(66);}
                        }//else payable amount not change
                        if($newPurPayment>0){
                            $update=$erp->purchasePayment($newPurPayment,$pur['supID']);
                            if($update==false){$error=__LINE__;SetMessage(66);}
                        }
                        //if(!isset($error)){$np=1;SetMessage(121,'Sale');}
                    }else{$error=__LINE__;SetMessage(66);}
                }
                if(!isset($error)){$np=1;SetMessage(104);}
            }
        }
    }
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        //        echo'<br>';echo $ac; 
        mysqli_query($GLOBALS['connection'],$ac);
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($np)){echo 's|';}else{echo 'e|';}

    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>