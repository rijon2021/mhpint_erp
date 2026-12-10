<?php
    $canPost    = $db->permission(50,'bID');
    if(!isset($_GET['purchase_draft_post'])){
        $order_date     = strtotime($_GET['order_date']);if($order_date<0){$order_date=TODAY_TIME;}
        $received_date  = strtotime($_GET['received_date']);if($received_date<0){$received_date=TODAY_TIME;}
        $save_type      = $_GET['save_type'];
        $draft_no       = $_GET['draft_no'];
        $pm_date        = intval($_GET['pm_date']);
        $sup_inv_no     = $_GET['sup_inv_no'];
        $pur_remarks    = $_GET['pur_remarks'];
        $pay_terms      = $_GET['pay_terms'];
        $bID            = intval($_GET['branch']);
        if($save_type!='draft'){if(!in_array($bID,$canPost)){$error=__LINE__;SetMessage(146,'Post This Invoice');}}
        if(!isset($error)){
            $b=$db->get_rowData($general->table(39),'bID',$bID);
            if(empty($b)){SetMessage(array(63,'Branch'));$error=__LINE__;}
            $supID = intval($_GET['supplier_id']);
            $invoice_total = floatval($_GET['invoice_total']);
            $discount = floatval($_GET['discount']);
            $payableAmount = $invoice_total-$discount;
            //if($save_type!='draft'){
            $sup=$erp->supplierInfoByID($supID);
            if(empty($sup)){SetMessage(40);$error=__LINE__;}
            elseif($sup['bID']!=$bID){SetMessage(40);$error=__LINE__;}

            //}

            if($draft_no!='none'){
                $draft_=$draft_no;
                $draft_no=intval($draft_no);
                if($draft_no==0){SetMessage(array(37,'Draft invoice '.$draft_));$error=__LINE__;}
                else{
                    $draft=$db->get_rowData($general->table(45),'purID',$draft_no);
                    if(empty($draft)){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
                }
            }
            $p_pid          = $_GET['p_pid'];
            $p_inv_qunt     = $_GET['p_inv_qunt'];
            $p_unit_price   = $_GET['p_unit_price'];
            $p_pids         = explode(',',$p_pid);
            $p_inv_qunts    = explode(',',$p_inv_qunt);
            $p_unit_prices  = explode(',',$p_unit_price);
        }
    }
    else{
        if(!empty($canPost)){
            $draft_no       = $_GET['draft_no'];
            $draft_=$draft_no;
            $save_type      = 'main';
            $draft_no=intval($draft_no);
            if($draft_no==0){SetMessage(array(37,'Draft invoice '.$draft_));$error=__LINE__;}
            else{
                $draft=$db->get_rowData($general->table(45),'purID',$draft_no);
                if(empty($draft)){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
                elseif(!in_array($draft['bID'],$canPost)){$error=__LINE__;SetMessage(146,'Post This Invoice');}
            }
            if(!isset($error)){
                $pm_date        = $draft['pmDate'];
                $order_date     = $draft['orderDate'];
                $received_date  = $draft['receiveDate'];
                $supID          = $draft['supID'];
                $sup            = $erp->supplierInfoByID($supID);

                $sup_inv_no     = $draft['supInvNo'];
                $pur_remarks    = $draft['remarks'];
                $pay_terms      = $draft['payTerms'];
                $bID            = $draft['bID'];
                $b              = $erp->branchInfoByID($bID);
                $pDetails       = $db->selectAll($general->table(46),'where purID='.$draft['purID']);
                $p_pids=$p_inv_qunts=$p_unit_prices=array();
                $invoice_total=0;
                if(!empty($pDetails)){
                    $i=0;
                    foreach($pDetails as $p){
                        $p_pids[$i]          = $p['pID'];
                        $p_inv_qunts[$i]     = $p['invoiceQuantity'];
                        $p_unit_prices[$i]   = $p['unitPrice'];
                        $invoice_total       +=($p['invoiceQuantity']*$p['unitPrice']);
                        $i++;
                    }
                }
                $discount = $draft['discount'];
                $payableAmount = $invoice_total-$discount;
            }
            //$error=__LINE__; 
        }else{$error=__LINE__;SetMessage(146,'Post This Invoice');}
    }
    if(!isset($error)){
        if($invoice_total==0){SetMessage(36,'Bill total amount');$error=__LINE__;}
        if($payableAmount<=0){SetMessage(42);$error=__LINE__;}
        if($b['bPurLedger']==0){SetMessage(129);$error=__LINE__;}
        else{
            $obl=$erp->accLedgerInfoByID($b['bPurLedger']);
            if(empty($obl)){SetMessage(129);$error=__LINE__;}
            if($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
        }
    }
    if(!isset($error)){
        $data = array(
            'bID'           => $bID,
            'supID'         => $supID,
            'pmDate'        => $pm_date,
            'supInvNo'      => $sup_inv_no,
            'grandTotal'    => $invoice_total,
            'discount'      => $discount,
            'payableAmount' => $payableAmount,
            'orderDate'     => $order_date,
            'receiveDate'   => $received_date,
            'remarks'       => $pur_remarks,
            'payTerms'      => $pay_terms
        );
        $erp->arrayUserInfoAdd($data);
        $products = array();
        $i=0;
        $cp = array();
        $pPriceInfo=array();
        foreach($p_pids as $pID){
            $pID=intval($pID);
            if(!in_array($pID,$cp)){
                $p=$erp->productInfoByID($pID);
                if(!empty($p)){
                    $cp[]=$pID;
                    $products[]= array(
                        'pID'               => $pID,
                        'invoiceQuantity'   => $p_inv_qunts[$i],
                        'unitPrice'         => $p_unit_prices[$i],
                        'uID'               => UID,
                        'pdTime'            => TIME
                    );
                }
                if($save_type!='draft'){
                    $query="select sum(st.currentQuantity) as cStock from stock st where st.pID=".$pID;
                    $curStock=$db->fetchQuery($query);
                    if(!empty($curStock)){
                        $curStock=intval($curStock[0]['cStock']);
                        if($curStock<0){$curStock=-$curStock;}
                    }else{$curStock=0;}
                    $pPurchase=$curStock+$p_inv_qunts[$i];
                    $tPrice=($curStock*$p['pUnitCost'])+($p_inv_qunts[$i]*$p_unit_prices[$i]);
                    $pUnitCost=round($tPrice/$pPurchase,4);
                    $pPriceInfo[$pID]=array(
                        'pPurchase' =>$pPurchase,
                        'tPrice'    =>$tPrice,
                        'pUnitCost' =>$pUnitCost
                    );
                }
                $i++;
            }else{SetMessage(44);$error=__LINE__;break;}
        }
        $trStart=$db->transactionStart();
        if($save_type=='draft'){
            if(!isset($error)){
                if(isset($draft)){
                    $where=array('purID'=>$draft['purID']);
                    $update=$db->update($general->table(45),$data,$where);
                    if($update){
                        $delete=$db->delete($general->table(46),$where);
                        if($delete!==true){$error=__LINE__;SetMessage(66);}
                    }else{$error=__LINE__;SetMessage(66);}
                    $purID=$draft['purID'];
                }
                else{
                    $purID = $db->insert($general->table(45),$data,'getId');
                }
                if($purID){
                    if(!empty($products)){
                        foreach($products as $pProduct){
                            if(isset($error)){break;}
                            $pProduct['purID']=$purID;
                            unset($pProduct['uID']);
                            $insert=$db->insert($general->table(46),$pProduct);
                            if(!$insert){$error=__LINE__;SetMessage(66);}
                        }
                    }
                    if(!isset($error)){$np=1;SetMessage(105);}
                }
            }
        }
        else{
            if(!isset($error)){
                $purID = $db->insert($general->table(15),$data,'getId');
                if($purID){
                    $brInvPrf=$db->get_data($general->table(39),'bID',$bID,'bInvPrf');
                    $invNumber = $brInvPrf.'-PINV'.str_pad($purID,6,0,STR_PAD_LEFT);
                    $data=array('invoiceNumber'=>$invNumber);
                    $where=array('purID'=>$purID);
                    $update=$db->update($general->table(15),$data,$where);if($update==false){$error=__LINE__;SetMessage(66);}
                    foreach($products as $pProduct){
                        if(isset($error)){break;}
                        $pID=$pProduct['pID'];
                        $pProduct['purID']=$purID;
                        $comData = array(
                            'pID'=>$pID,
                            'bID'=>$bID
                        );
                        $comWhere = 'where pID='.$pID.' and bID='.$bID;
                        //Update product stock
                        $insert=$db->insert($general->table(16),$pProduct);
                        if($insert){
                            $stData = $db->getRowData($general->table(13),$comWhere);
                            if(empty($stData)){
                                $insert = $db->insert($general->table(13),$comData);
                                if($insert==false){$error=__LINE__;SetMessage(66);}
                                $stData = $db->getRowData($general->table(13),$comWhere);
                                if(empty($stData)){$error=__LINE__;SetMessage(66);}
                            }
                            $cQ = $stData['currentQuantity']+$pProduct['invoiceQuantity'];
                            $stUp = $erp->productStockUpdate($stData['currentQuantity'],$cQ,$comData);
                            if($stUp==true){
                                $stockLog = $erp->productStockLogCreate($pID,$bID,PRODUCT_ST_CH_BY_PURCHASE,$purID,$pProduct['invoiceQuantity'],$order_date,$received_date);
                                if($stockLog==true){
                                    if(isset($pPriceInfo[$pID])){
                                        $where=array('pID'=>$pID);
                                        $update=$db->update($general->table(8),$pPriceInfo[$pID],$where);
                                        if($update==true){
                                            $data=array(
                                                'pID'           => $pID,
                                                'pUnitCost'     => $pPriceInfo[$pID]['pUnitCost'],
                                                'refID'         => $purID,
                                                'createdBy'     => UID,
                                                'pucChangeTime' => TIME
                                            );
                                            $insert = $db->insert($general->table(14),$data);
                                            if($insert==false){$error=__LINE__;SetMessage(66);}
                                        }else{$error=__LINE__;SetMessage(66);}
                                    }else{$error=__LINE__;SetMessage(66);}
                                }else{$error=__LINE__;SetMessage(66);}
                            }else{$error=__LINE__;SetMessage(66);}
                        }else{$error=__LINE__;SetMessage(66);}
                    }
                    if(!isset($error)){
                        $sl=$erp->accLedgerInfoBycode($sup['lCode']);
                        $ledgerBanalce=$erp->accLedgerBalanceByID($sl['lID']);
                        $lg=array($b['bPurLedger'],$sl['lID']);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_DEBIT,$payableAmount,$invNumber.','.$sup['supCompanyName']);
                        $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_PURCHASE_VCID,$invNumber,$order_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_PURCHASE,$purID);
                        if($newVoucher==false){SetMessage(66);$error=__LINE__;}
                        if(!isset($error)){
                            if($ledgerBanalce>0&&!isset($error)){
                                $erp->purchasePayment($ledgerBanalce,$sup['supID']);
                                //                                    $error=__LINE__;
                            }
                        }
                    }

                    $draft_no=intval($draft_no);
                    if($draft_no!=0){
                        $where=array('purID'=>$draft_no);
                        $delete=$db->delete($general->table(45),$where);
                        if($delete!==true){$error=__LINE__;SetMessage(66);}
                    }
                    if(!isset($error)){$np=1;SetMessage(43);}
                }
            }
        }
    }
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'],$ac);
    }
    if($save_type=='draft'){
        if(!isset($purID))$purID='none';
    }else{
        if(!isset($purID)){$purID='none';}else{$purID=@$invNumber;}
    }
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($np)){echo 's|'.$purID.'|';}else{echo 'e|'.$purID.'|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
