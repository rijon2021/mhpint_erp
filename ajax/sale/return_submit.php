<?php
    $sID = intval($_GET['sale_return_submit']);
    $sell = $db->get_rowData($general->table(30),'sID',$sID);
    if(empty($sell)){SetMessage(85);$error=__LINE__;}
    if(!isset($error)){
        $c = $db->get_rowData($general->table(22),'cID',$sell['cID']);
        $products = $db->selectAll($general->table(106),'where sID='.$sID);
        $general->arrayIndexChange($products,'pID');
        $oldCheck = $db->selectAll($general->table(35),'where sID='.$sID.' group by pID','sID,sum(quantity) as quantity,pID');
        if(!empty($oldCheck))$general->arrayIndexChange($oldCheck,'pID');
        $sdIDs = $_GET['p'];
        $sdIDs = explode(',',$sdIDs);
        $rData = array();
        $returnAmount=0;
        foreach($sdIDs as $pID){
            $pID=intval($pID);
            if(array_key_exists($pID,$products)){
                $sd = $products[$pID];
                $rQuantity      = intval(@$_GET['quantity_'.$pID]);
                $rRemarks       = @$_GET['remarks_'.$pID];
                if($rQuantity>0){
                    $pName = $erp->productNameByID($pID);
                    if(isset($oldCheck[$pID])){
                        $cQty=$sd['quantity']-$oldCheck[$pID]['quantity'];
                    }
                    else{
                        $cQty=$sd['quantity'];
                    }

                    if($rQuantity>$cQty){SetMessage(array(63,'product quantity for '.$pName));$error=__LINE__;}
                    if(!isset($error)){
                        $rData[$pID] = array(
                            'sID'           => $sID,
                            'pID'           => $sd['pID'],
                            'quantity'      => $rQuantity,
                            'remarks'       => $rRemarks,
                            'createdBy'     => UID,
                            'createdOn'     => TIME
                        );
                        $returnAmount+=$rQuantity*$sd['unitPrice'];
                    }
                }
            }else{
                SetMessage(63,$sell['invoiceNumber']); 
                SetMessage(83);$error=__LINE__;}
            if(isset($error)){break;}
        }
        if(!isset($error)){
            if(!empty($rData)){
                $b=$erp->branchInfoByID($sell['bID']);
                $rInvNo=($db->maxID($general->table(34),'srID'))+1;
                $rInvNo=$b['bInvPrf'].'-RINV'.str_pad($rInvNo,4,0,STR_PAD_LEFT);
                $trStart=$db->transactionStart();

                if($sell['discount']!=0){
                    $minusDiscount=$general->getRatio($sell['total'],$sell['discount'],$returnAmount);
                    $returnAble=$returnAmount-$minusDiscount;
                }else{$returnAble=$returnAmount;$minusDiscount=0;}
                $extAmount=0;
                if($sell['taxP']!=0){
                    $srTax=$general->percentage($sell['taxP'],$returnAble);
                    $extAmount+=$srTax;
                }else{$srTax=0;}
                if($sell['vatP']!=0){
                    $srVat=$general->percentage($sell['vatP'],$returnAble);
                    $extAmount+=$srVat;
                }else{$srVat=0;}
                $newAmount=$returnAble+$extAmount;
                $data=array(
                    'sID'           => $sID,
                    'invoiceNumber' => $rInvNo,
                    'srTotal'       => $returnAmount,
                    'srDiscount'    => $minusDiscount,
                    'srVat'         => $srVat,
                    'srTax'         => $srTax,
                    'srReturnAble'  => $newAmount
                );
                $erp->arrayUserInfoAdd($data);
                $srID=$db->insert($general->table(34),$data,'getId');
                if($srID!=false){
                    foreach($rData as $pID=>$d){
                        $d['srID']=$srID;
                        $insert=$db->insert($general->table(35),$d);
                        if($insert){
                            $pStock = $erp->productStockByID($pID,$sell['bID']);
                            $crStock = $pStock+$d['quantity'];
                            $stUp = $erp->productStockUpdate($pStock,$crStock,array('pID'=>$pID,'bID'=>$sell['bID']));
                            if($stUp==true){
                                $stUp==$erp->productStockLogCreate($pID,$sell['bID'],PRODUCT_ST_CH_BY_SELL_RETURN,$srID,$d['quantity'],TODAY_TIME,TODAY_TIME);
                                if($stUp==false){$error=__LINE__;}
                            }
                        }else{$error=__LINE__;SetMessage(66);}
                    }
                    if(!isset($error)){
                        //customer ledger update
                        $c=$erp->customerInfoByID($sell['cID']);
                        $sl=$erp->accLedgerInfoBycode($c['lCode']);
                        $lg=array($sl['lID'],$b['bSaleLedger']);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_CREDIT,$newAmount,$sell['invoiceNumber'].', Return, '.$c['cCompanyName']);
                        $newVoucher=$erp->accNewVoucherCreate($sell['bID'],ACCOUNT_SALSE_VCID,$sell['invoiceNumber'],TODAY_TIME,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_SALE_RETURN,$srID);
                        if($newVoucher==true){
                            $due=$sell['netAmount']-$sell['sPay'];
                            /*সেল রিটার্নের পর চেক করতে হবে ঐ সেলে কি পরিমান ডিউ আছে। যদি ডিউ রিটার্ন এমাউন্টের চেয়ে বেশী হয় তাহলে যে পরিমান রিটার্ন হল ঐ পরিমান পেমেন্ট করে দিতে হবে। আর যদি আগেই ফুল কিছু পরিমান পেমেন্ট করা থাকে এবং ডিউ যদি রিটার্নের থেকে কম হয় তা যা ডিউ আছে তা পেমেন্ট করে দিতে হবে আর বাড়তি টাকা pay/cheque এর রুলস অনুসারে ডিস্ট্রিবিউট করে দিতে হবে।*/
                            if($due>0){
                                if($due>$newAmount){
                                    $data=array('sPay'=>$sell['sPay']+$newAmount);
                                    $where=array('sID'=>$sID);
                                    $update=$db->update($general->table(30),$data,$where);
                                    if($update==false){$error=__LINE__;SetMessage(66);}
                                }
                                else{
                                    $data=array('sPay'=>$sell['netAmount']);
                                    $where=array('sID'=>$sID);
                                    $update=$db->update($general->table(30),$data,$where);
                                    if($update==false){$error=__LINE__;SetMessage(66);}
                                    $extAmount=$newAmount-$due;
                                    $update=$erp->salePayment($extAmount,$sell['cID']);
                                    if($update==false){$error=__LINE__;SetMessage(66);}
                                }
                            }
                            else{
                                $data=array('sPay'=>$sell['netAmount']);
                                $where=array('sID'=>$sID);
                                $update=$db->update($general->table(30),$data,$where);
                                if($update==false){$error=__LINE__;SetMessage(66);}
                                $update=$erp->salePayment($newAmount,$sell['cID']);
                                if($update==false){$error=__LINE__;SetMessage(66);}

                            }
                        }else{$error=__LINE__;SetMessage(66);}

                        if(!isset($error)){$rs=1;SetMessage(84);}else{SetMessage(66);$error=__LINE__;}
                    }
                }else{$error=__LINE__;SetMessage(66);}
            }else{SetMessage(86);$error=__LINE__;}
        }
    }
    //    if(!isset($error)){$error=__LINE__;}
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(63,'Error Line : '.$error);}}
    if(isset($trStart)){if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';} mysqli_query($GLOBALS['connection'], $ac);}
    if(isset($rs)&&!isset($error)){echo 's|';}else{echo 'e|';}
    show_msg();
?>
