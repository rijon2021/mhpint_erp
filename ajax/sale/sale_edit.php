<?php
    $eStatus=$db->modulePermission(54,'bID');
    $sell_invoice_no        = $_GET["sale_edit"];
    $s=$db->get_rowData($general->table(30),'invoiceNumber',$sell_invoice_no);
    $sID=$s['sID'];
    if(empty($s)){SetMessage(array(63,'sale edit request'));$error=__LINE__;}
    if(!in_array($s['bID'],$eStatus)){$error=__LINE__;SetMessage(52,'This sale edit');}
    if(!isset($error)){
        $saleDetails=$db->selectAll($general->table(106),'where sID='.$sID);
        $general->arrayIndexChange($saleDetails,'pID');
        $sell_p_pid     = $_GET["sell_p_pid"];
        $sell_p_inv_qty = $_GET["sell_p_inv_qty"];
        $sell_p_un_prc  = $_GET["sell_p_un_prc"];
        $sale_remarks   = $_GET["sale_remarks"];
        $discount       = floatval($_GET['discount']);
        $vatp           = floatval($_GET['sell_f_vatp']);
        $taxp           = floatval($_GET['sell_f_taxp']);
        $cID            = intval($_GET["cus_i_code"]);
        $invoice_to     = $_GET['invoice_to'];
        $cus_cont_person= $_GET['cus_cont_person'];
        $cus_c_address  = $_GET['cus_c_address'];
        $bID            = $s['bID'];
        $sell_ref_id    = $_GET["sell_ref_id"];
        $pay_terms      = $_GET['pay_terms'];
        $print_serial   = $_GET['print_serial'];

        $sell_billing_date      = strtotime($_GET['sell_billing_date']);if($sell_billing_date<0)$sell_billing_date=0;
        $sell_delivery_date     = strtotime($_GET['sell_delivery_date']);if($sell_delivery_date<0){$sell_delivery_date=0;}

        $c = $db->get_rowData($general->table(22),'cID',$cID);
        if(empty($cID)){SetMessage(array(36,'Customar'));$error=__LINE__;}
        elseif($c['bID']!=$bID){SetMessage(65);$error=__LINE__;}
        else{
            if(!empty($cus_c_address)&& !empty($invoice_to)){
                if($c['cContactPerson']!=$cus_cont_person||$c['cAddress']!=$cus_c_address){
                    $sChAddr=1;
                    $sCusContPer=$cus_cont_person;
                    $sCusAddress=$cus_c_address;

                }else{
                    $sChAddr=0;
                    $sCusContPer='';
                    $sCusAddress='';
                }
                if($invoice_to!=$c['cCompanyName']){
                    $invTo=$invoice_to;
                }else{$invTo='';}
            }else{$error=__LINE__;SetMessage(36,'Invoice To, Customer and Address');}
        } 

        $b=$erp->branchInfoByID($bID);
        if($b['bSaleLedger']==0){SetMessage(129);$error=__LINE__;}
        else{
            $obl=$erp->accLedgerInfoByID($b['bSaleLedger']);
            if(empty($obl)){SetMessage(129);$error=__LINE__;}
            elseif($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
        }

        if(!isset($error)){
            $sell_p_pid     = explode(',',$sell_p_pid);
            $sell_p_inv_qty = explode(',',$sell_p_inv_qty);
            $sell_p_un_prc  = explode(',',$sell_p_un_prc);
            $cp = array();
            $i=0;
            $fStockArray = array();
            $editProduct=$products=array();
            foreach($sell_p_pid as $pr){
                if(isset($error)){break;}
                $pr=intval($pr);
                $p=$db->get_rowData($general->table(8),'pID',$pr);
                if(!empty($p)){
                    if(!in_array($pr,$cp)){
                        $qu=intval($sell_p_inv_qty[$i]);
                        $unit_price=floatval($sell_p_un_prc[$i]);
                        if($qu<1){SetMessage(array(74,$p['pName']));$error=__LINE__;}
                        if($unit_price<=0){SetMessage(array(74,'Unit price for [<i>'.$p['pName'].'</i>]'));$error=__LINE__;}
                        else{
                            $salePrice=$erp->getSalePrice($pr,$c['prcID']);
                            if($unit_price<$salePrice){SetMessage(array(63,'Sale price for [<i>'.$p['pName'].'</i>]'));$error=__LINE__;}
                        }
                        if(array_key_exists($pr,$saleDetails)){
                            if($saleDetails[$pr]['quantity']<$qu){
                                $ch=$qu-$saleDetails[$pr]['quantity'];
                                $stock= $erp->productStockByID($pr,$bID);
                                if($stock<$ch){
                                    $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$bID);
                                    if($minusSaleStatus==false){SetMessage(array(70,$p['pName'],$stock,$ch));$error=__LINE__;}
                                }
                            }
                        }
                        else{
                            if($stock<$qu){
                                $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$bID);
                                if($minusSaleStatus==false){SetMessage(array(70,$p['pName'],$stock,$qu));$error=__LINE__;}
                            }
                        }
                        $cp[]=$pr;
                        $editProduct[$pr]= array(
                            'pID'       => $pr,
                            'quantity'  => $qu,
                            'unitPrice' => $unit_price
                        );
                    }else{SetMessage(array(69,$p['pName']));$error=__LINE__;}
                }
                $i++;
            }
            $qch=$rmv=$nprd=array();

            foreach($saleDetails as $k=>$pd){if(array_key_exists($k,$editProduct)){$qch[$k]=$editProduct[$k];}else{$rmv[$k]=$saleDetails[$k];}}
            foreach($editProduct as $k=>$pd){if(!array_key_exists($k,$saleDetails)){$nprd[$k]=$k;}}
            foreach($qch as $k=>$pr){
                $pc=0;
                if($qch[$k]['quantity']!=$saleDetails[$k]['quantity']){$nq=$qch[$k]['quantity']-$saleDetails[$k]['quantity'];$tmpProducts[$k]['quantity']=$nq;$pc=1;}
                else{$tmpProducts[$k]['quantity']=0;}
                if($qch[$k]['unitPrice']!=$saleDetails[$k]['unitPrice']){$nq=$qch[$k]['unitPrice']-$saleDetails[$k]['unitPrice'];$tmpProducts[$k]['unitPrice']=$nq;$pc=1;}
                else{$tmpProducts[$k]['unitPrice']=0;}
                if($pc==1){
                    $products[$k]=array(
                        'sID'               => $sID,
                        'pID'               => $k,
                        'quantity'          => $tmpProducts[$k]['quantity'],
                        'unitPrice'         => $tmpProducts[$k]['unitPrice'],
                        'uID'               => UID,
                        'sdTime'            => TIME
                    );
                }
            }
            foreach($rmv as $k=>$pr){
                $products[$k]=array(
                    'sID'               => $sID,
                    'pID'               => $k,
                    'quantity'          => -$saleDetails[$k]['quantity'],
                    'unitPrice'         => -$saleDetails[$k]['unitPrice'],
                    'uID'               => UID,
                    'sdTime'            => TIME
                );
            }
            foreach($nprd as $k=>$pr){
                $products[$k]=array(
                    'sID'               => $sID,
                    'pID'               => $k,
                    'quantity'          => $editProduct[$k]['quantity'],
                    'unitPrice'         => $editProduct[$k]['unitPrice'],
                    'uID'               => UID,
                    'sdTime'            => TIME
                );
            }
            if(!isset($error)){
                $trStart=$db->transactionStart();
                foreach($products as $p){
                    $insert=$db->insert($general->table(31),$p);
                    if($insert){
                        if($p['quantity']!=0){
                            $stData = $erp->productStockByID($p['pID'],$bID);
                            $cQ     = $stData-$p['quantity'];
                            $stUp   =$erp->productStockUpdate($stData,$cQ,array('pID'=>$p['pID'],'bID'=>$bID));
                            if($stUp==true){
                                $stockLog=$erp->productStockLogCreate($p['pID'],$bID,PRODUCT_ST_CH_BY_SELL_EDIT,$sID,-$p['quantity'],$sell_billing_date,$sell_delivery_date);
                                if($stockLog==false){$error=__LINE__;}
                            }
                        }
                    }else{SetMessage(66);$error=__LINE__;break;}
                }
                if(!isset($error)){
                    $sInfo= $db->selectAll($general->table(106),'where sID='.$sID,'sum(amount) as amount,sum(cost) as cost');
                    $curAmount  = $sInfo[0]['amount'];  
                    $curCost    = $sInfo[0]['cost'];
                    $discountF= $curAmount*$discount/100;
                    $grandTotal= $curAmount-$discountF;
                    /*$grandTotal = $curAmount-$discount;*/
                    if($grandTotal<=0){SetMessage(array(63,'Discount Amount'));$error=__LINE__;}  

                    if($vatp>0){$VAT=$general->percentage($vatp,$grandTotal);}else{$VAT=0;}
                    if($taxp>0){$TAX=$general->percentage($taxp,$grandTotal);}else{$TAX=0;}
                    $payableAmount=$grandTotal+$VAT+$TAX;
                    if($payableAmount<$s['sPay']){
                        $newSalePayment=$s['sPay']-$payableAmount;
                        $sPay=$payableAmount;
                    }else{
                        $sPay=$s['sPay'];
                        $newSalePayment=0;
                    }
                    if(!isset($error)){
                        $changAmount=$payableAmount-$s['netAmount'];
                        $data = array(
                            'refID'         => $sell_ref_id,
                            'payTerms'      => $pay_terms,
                            'cID'           => $c['cID'],
                            'billingDate'   => $sell_billing_date,
                            'deliveryDate'  => $sell_delivery_date,
                            'total'         => $curAmount,
                            'totalCost'     => $curCost,
                            'discountP'     => $discount,
                            'discount'      => $discountF,
                            'grandTotal'    => $grandTotal,
                            'vatP'          => $vatp,
                            'vat'           => $VAT,
                            'taxP'          => $taxp,
                            'tax'           => $TAX,
                            'sChAddr'       => $sChAddr,
                            'sPrintSerial'  => $print_serial,
                            'sCusContPer'   => $sCusContPer,
                            'sCusAddress'   => $sCusAddress,
                            'sInvTo'        => $invTo,
                            'netAmount'     => $payableAmount,
                            'sPay'          => $sPay,
                            'remarks'       => $sale_remarks,
                            'modifiedBy'    => UID,
                            'modifiedOn'    => TIME
                        );
                        $where=array('sID'=>$sID);
                        $update=$db->update($general->table(30),$data,$where);
                        if($update){ 
                            if($changAmount!=0){
                                $sl=$erp->accLedgerInfoBycode($c['lCode']);
                                if(empty($sl)){SetMessage(63,'customer ledger ID');$error=__LINE__;}
                                $particulars = $sell_invoice_no.', Invoice Edit '.$c['cCompanyName'];
                                $lg=array($sl['lID'],$b['bSaleLedger']);
                                if($changAmount>0){
                                    $act=ACCOUNT_COLUMN_TYPE_DEBIT;
                                }//Edit amount big to old sale amount
                                else{
                                    $act=ACCOUNT_COLUMN_TYPE_CREDIT;
                                    $changAmount=-$changAmount;
                                }//Edit amount small to old sale amount
                                $nvInfo=$erp->accNewOpeningVoucherInformationCreate($act,$changAmount,$particulars,ACCOUNT_CASH_BALANCE_PMID);
                                $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_SALSE_VCID,$sell_invoice_no,$sell_billing_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_SALE_EDIT,$sID);
                                if($newVoucher==false){$error=__LINE__;SetMessage(66);}
                            }//else payable amount not change
                            if($newSalePayment>0){
                                $update=$erp->salePayment($newSalePayment,$s['cID']);
                                if($update==false){$error=__LINE__;SetMessage(66);}
                            }
                            if(!isset($error)){$np=1;SetMessage(121,'Sale');}
                        }else{$error=__LINE__;SetMessage(66);}
                    }
                }
            }
        }
        //        $error=(!isset($error))?$error=__LINE__:$error;
        if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
        if(isset($trStart)){
            if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
            mysqli_query($GLOBALS['connection'],$ac);
        }
    }
    if(isset($np)){echo 's|';}else{echo 'e|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
