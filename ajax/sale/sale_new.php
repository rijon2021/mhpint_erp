<?php
    $canCashSale    = $db->permission(33,'bID');
    $pbStatus       = $db->permission(18,'bID');
    $canPostSale    = $db->permission(49,'bID');
    $with_delivery  = 1;
    if(!isset($_GET['sale_draft_post'])){
        $save_type      = $_POST['save_type'];
        $draft_no       = $_POST['draft_no'];
        $sell_p_pid     = $_POST["sell_p_pid"];
        $sell_p_unique  = $_POST["sell_p_unique"];
        $sell_p_inv_qty = $_POST["sell_p_inv_qty"];
        $sell_p_un_prc  = $_POST["sell_p_un_prc"];
        $sell_p_pid     = explode(',',$sell_p_pid);
        $sell_p_unique  = explode(',',$sell_p_unique);
        $sell_p_inv_qty = explode(',',$sell_p_inv_qty);
        $sell_p_un_prc  = explode(',',$sell_p_un_prc);
        $sale_remarks   = $_POST["sale_remarks"];
        $discount       = floatval($_POST['discount']);
        $sell_f_paid    = floatval($_POST['sell_f_paid']);
        $vatp           = floatval($_POST['sell_f_vatp']);
        $taxp           = floatval($_POST['sell_f_taxp']);
        $cID            = intval($_POST["cus_i_code"]);
        $invoice_to     = $_POST['invoice_to'];
        $cus_cont_person= $_POST['cus_cont_person'];
        $cus_c_address  = $_POST['cus_c_address'];
        $delInfo        = $_POST['del'];
        $bID            = intval($_POST["sale_branch"]);
        $sell_ref_id    = $_POST["sell_ref_id"];
        $pay_terms      = $_POST['pay_terms'];
        $with_delivery  = intval($_POST['with_delivery']);
        $with_delivery   = ($with_delivery!=0)?1:0;
        $print_serial   = intval($_POST['print_serial']);
        $print_serial   = ($print_serial!=0)?1:0;

        $sell_billing_date      = strtotime($_POST['sell_billing_date']);if($sell_billing_date<1)$sell_billing_date=TODAY_TIME;
        $sell_delivery_date     = strtotime($_POST['sell_delivery_date']);if($sell_delivery_date<1)$sell_delivery_date=TODAY_TIME;
    }
    else{
        if(!empty($canPostSale)){
            $draft_no   = intval($_GET['draft_no']);
            if($draft_no==0){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
            else{
                $draft=$db->get_rowData($general->table(47),'sID',$draft_no);
                if(empty($draft)){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
            }
            if(!isset($error)){
                $sell_p_pid=$sell_p_inv_qty=$sell_p_un_prc=array();

                $tS=$db->fetchQuery("select count(dspsID) as t from ".$general->table(63)." where sID=".$draft_no);
                $tS=$tS[0]['t'];
                if($tS<=0){
                    $with_delivery  = 0;
                }
                $save_type          = 'main';
                $sale_remarks       = $draft['remarks'];
                $discount           = $draft['discount'];
                $sell_f_paid        = $draft['sPay'];
                $vatp               = $draft['vatP'];
                $taxp               = $draft['taxP'];
                $cID                = $draft['cID'];
                $bID                = $draft['bID'];
                $sell_ref_id        = $draft['refID'];
                $pay_terms          = $draft['payTerms'];
                $sell_billing_date  = $draft['billingDate'];
                $sell_delivery_date = $draft['deliveryDate'];
                $print_serial       = $draft['sPrintSerial'];
                $c = $db->get_rowData($general->table(22),'cID',$cID);
                if($draft['sChAddr']==1){
                    $sChAddr=1;
                    $cus_cont_person=$draft['sCusContPer'];
                    $cus_c_address  =$draft['sCusAddress'];
                }
                else{
                    $sChAddr=0;
                    $cus_cont_person=$c['cContactPerson'];
                    $cus_c_address  =$c['cAddress'];

                }
                $invoice_to     = ($draft['sInvTo']=='')?$c['cCompanyName']:$draft['sInvTo'];
                $pDetails=$db->selectAll($general->table(48),'where sID='.$draft['sID']);
                $delInfo=array();
                $sell_p_unique=array();
                if(!empty($pDetails)){
                    $i=0;
                    foreach($pDetails as $p){
                        $sell_p_pid[$i]     = $p['pID'];
                        $sell_p_inv_qty[$i] = $p['quantity'];
                        $sell_p_un_prc[$i]  = $p['unitPrice'];
                        $sell_p_unique[$i]=$i;
                        if($with_delivery==1){
                            $serials=$db->selectAll($general->table(63),'where sID='.$draft_no.' and pID='.$p['pID']);
                            if(!empty($serials)){
                                foreach($serials as $sr){
                                    $delInfo[$i][]=array(
                                        's'=>$sr['srlNo'],
                                        'p'=>$sr['pO']
                                    );
                                }
                            }
                        }
                        $i++;
                    }
                }
            }
        }else{$error=__LINE__;SetMessage(146,'Post This Sale');}
    }
    if(!isset($error)){if($save_type!='draft'){if(!in_array($bID,$canPostSale)){$error=__LINE__;SetMessage(146,'Post This Sale');}}}
    if($pay_terms==''){$error=$error=__LINE__;SetMessage(36,'Pay Terms');}
    if(!isset($error)){
        $b=$erp->branchInfoByID($bID);
        if(!empty($b)){
            if(!in_array($bID,$pbStatus)){$error=__LINE__;SetMessage(132,$b['bName']);}
            elseif($sell_f_paid>0){
                if(!in_array($bID,$canCashSale)){$error=__LINE__;SetMessage(133,$b['bName']);}
            }
            if($cID==0){SetMessage(array(36,'Customar'));$error=__LINE__;}
            else{
                $c = $db->get_rowData($general->table(22),'cID',$cID);
                if(empty($cID)){SetMessage(array(36,'Customar'));$error=__LINE__;}
                elseif($c['bID']!=$bID){SetMessage(65);$error=__LINE__;}
                else{
                    if(/*!empty($cus_cont_person)&&*/ !empty($cus_c_address)&& !empty($invoice_to)){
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
            }
            if($b['bSaleLedger']==0){SetMessage(129);$error=__LINE__;}
            else{
                $obl=$erp->accLedgerInfoByID($b['bSaleLedger']);
                $cbl=$erp->accLedgerInfoByID($b['bCashLedger']);
                if(empty($obl)){SetMessage(129);$error=__LINE__;}
                elseif($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
                elseif(empty($cbl)){SetMessage(129);$error=__LINE__;}
                elseif($cbl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
            }
        }
        else{SetMessage(array(63,'Branch'));$error=__LINE__;}
        if($draft_no!='none'){
            $draft_no=intval($draft_no);
            if($draft_no==0){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
            else{
                $draft=$db->get_rowData($general->table(47),'sID',$draft_no);
                if(empty($draft)){SetMessage(array(37,'Draft invoice'));$error=__LINE__;}
            }
        }
    }
    if(!isset($error)){
        $sl=$erp->accLedgerInfoBycode($c['lCode']);
        $cp = array();
        $i=0;
        //        $fStockArray    = array();
        $products   = array();
        $dPrSerials        = array();
        foreach($sell_p_pid as $pID){
            $pID=intval($pID);
            $inv_qnt = intval($sell_p_inv_qty[$i]);
            $p=$erp->productInfoByID($pID);
            $unit_price = intval($sell_p_un_prc[$i]);
            if(!empty($p)){
                if(in_array($pID,$cp)&&$sell_p_inv_qty[$i]!=0){SetMessage(69,$p['pName']);$error=__LINE__;}
                if($save_type!='draft'){
                    $stock      = $erp->productStockByID($pID,$bID);
                    //                    if($unit_price==0){SetMessage(array(63,'Unit price for [<i>'.$p['pName'].'</i>]'));$error=__LINE__;}
                    //                    else{
                    //                        $salePrice=$erp->getSalePrice($pID,$c['prcID']);
                    //                        if($unit_price<$salePrice){SetMessage(63,'Sale price for [<i>'.$p['pName'].$salePrice.'</i>]');$error=__LINE__;}
                    //                    }
                    if($stock<$inv_qnt){
                        $minusSaleStatus=(isset($minusSaleStatus))?$minusSaleStatus:$db->permission(46,$bID);
                        if($minusSaleStatus==false){SetMessage(array(70,$p['pName'],$stock,$inv_qnt));$error=__LINE__;}
                    }

                    if($p['pUnitCost']==0){$error=__LINE__;SetMessage(140,$p['pName']);}
                }
                if(!isset($error)){
                    $cp[]=$pID;
                    $products[]= array(
                        'pID'           => $pID,
                        'quantity'      => $inv_qnt,
                        'unitPrice'     => $unit_price,
                        'pUnitCost'     => $p['pUnitCost'],
                        'uID'           => UID,
                        'sdTime'        => TIME
                    );
                }
                if(isset($delInfo[$sell_p_unique[$i]])){
                    $dPrSerials[$pID]=$delInfo[$sell_p_unique[$i]];
                }

            }
            $i++;
        }
        if(!isset($error)){if(empty($products)){SetMessage(75);$error=__LINE__;}}
        if(!isset($error)){
            $billAmount = 0;
            $billCost = 0;
            if(!empty($products)){
                foreach($products as $p){
                    $subTotal=$p['quantity']*$p['unitPrice'];
                    $subCos=$p['quantity']*$p['pUnitCost'];
                    $billAmount+=$subTotal;
                    $billCost+=$subCos;
                }
            }
            $discountF= $billAmount*$discount/100;
            $grandTotal= $billAmount-$discountF;
            if($grandTotal<=0){SetMessage(array(63,'Discount Amount'));$error=__LINE__;}  
            if($vatp>0){$VAT=$general->percentage($vatp,$grandTotal);}else{$VAT=0;}
            if($taxp>0){$TAX=$general->percentage($taxp,$grandTotal);}else{$TAX=0;}
            $netSell=$grandTotal+$VAT+$TAX;
            if($save_type!='draft'){
                if($netSell<=0){SetMessage(76);$error=__LINE__;}
                if($sell_f_paid>0){
                    if($sell_f_paid>$netSell){SetMessage(130);$error=__LINE__;}
                }
            }

        }
        if(!isset($error)){
            $due=$erp->currentDueByLID($sl['lID']);
            //$due+=$netSell;
            $trStart=$db->transactionStart();

            if($with_delivery==1){
                $sDeleviry=DELIVERY_STATUS_FULL_COMPLETE;
            }else{$sDeleviry=0;}
            $data = array(
                'refID'         => $sell_ref_id,
                'payTerms'      => $pay_terms,
                'cID'           => $cID,
                'bID'           => $bID,
                'totalCost'     => $billCost,
                'total'         => $billAmount,
                'discountP'     => $discount,
                'discount'      => $discountF,
                'grandTotal'    => $grandTotal,
                'vatP'          => $vatp,
                'vat'           => $VAT,
                'taxP'          => $taxp,
                'tax'           => $TAX,
                'netAmount'     => $netSell,
                'sPay'          => $sell_f_paid,
                'sPrevDue'      => $due,
                'sDeleviry'     => $sDeleviry,
                'sPrintSerial'  => $print_serial,
                'sChAddr'       => $sChAddr,
                'sCusContPer'   => $sCusContPer,
                'sCusAddress'   => $sCusAddress,
                'sInvTo'        => $invTo,
                'billingDate'   => $sell_billing_date,
                'deliveryDate'  => $sell_delivery_date,
                'remarks'       => $sale_remarks,
                'sTime'         => TIME
            );
            $erp->arrayUserInfoAdd($data);
            if($save_type=='draft'){
                if(isset($draft)){
                    $where=array('sID'=>$draft['sID']);
                    $update=$db->update($general->table(47),$data,$where);
                    if($update==false){$error=$error=__LINE__;SetMessage(66);}
                    if($cID==$b['bCashCustomer']){
                        $data['sRepBy']=UID;
                    }
                    else{
                        $data['sRepBy']= $draft['sRepBy'];
                    }
                    $sID=$draft['sID'];
                    $delete=$db->delete($general->table(48),$where);
                    if($delete==false){$error=__LINE__;}
                }
                else{
                    $data['sBy']=UID;
                    if($cID==$b['bCashCustomer']){
                        $data['sRepBy']=UID;
                    }
                    else{
                        $data['sRepBy']=$c['cRepBy'];
                    }
                    $sID=$db->insert($general->table(47),$data,'getId');
                    if($sID==false){$error=__LINE__;SetMessage(66);}
                }
                if(!isset($error)){
                    if($sID){
                        foreach($products as $p){
                            $p['sID']=$sID;
                            $insert=$db->insert($general->table(48),$p);
                            if(!$insert){break;SetMessage(66);$error=__LINE__;}
                        }

                        if(!isset($error)){
                            if(isset($draft)){
                                $where=array('sID'=>$sID);
                                $delete=$db->delete($general->table(63),$where);if($delete==false){$error=$error=__LINE__;SetMessage(66);}
                            }
                            if($with_delivery==1){
                                foreach($dPrSerials as $pID=>$psp){
                                    foreach($psp as $ps){
                                        $data=array(
                                            'sID'   => $sID,
                                            'pID'   => $pID,
                                            'srlNo' => $ps['s'],
                                            'pO'    => $ps['p']
                                        );
                                        $insert=$db->insert($general->table(63),$data);
                                        if($insert==false){$error=$error=__LINE__;SetMessage(66);break;}
                                    }
                                }

                            }
                        }

                        if(!isset($error)){$np=1;SetMessage(106);}
                    }else{$error=__LINE__;SetMessage(66);}
                }
            }
            else{
                if($cID==$b['bCashCustomer']){
                    if(isset($draft)){
                        $data['sRepBy']=$draft['sRepBy'];
                    }
                    else{
                        $data['sRepBy']=UID;
                    }
                }
                else{
                    if(isset($draft)){
                        $data['sRepBy']=$draft['sRepBy'];
                    }
                    else{
                        $data['sRepBy']=$c['cRepBy'];
                    }
                }

                if(isset($draft)){
                    $data['sBy']=$draft['sBy'];
                }
                else{
                    $data['sBy']=UID;
                }
                $sID=$db->insert($general->table(30),$data,'getId');
                if($sID){
                    $brInvPrf=$db->get_data($general->table(39),'bID',$bID,'bInvPrf');
                    $invNumber=$brInvPrf.'-INV'.str_pad($sID,6,0,STR_PAD_LEFT);
                    $data=array('invoiceNumber'=>$invNumber);
                    $where=array('sID'=>$sID);
                    $update=$db->update($general->table(30),$data,$where);if($update==false){$error=__LINE__;}

                    foreach($products as $p){
                        $p['sID']=$sID;
                        $insert=$db->insert($general->table(31),$p);
                        if($insert){
                            $tStock = $db->getRowData($general->table(13),'where pID='.$p['pID'].' and bID='.$bID);
                            if(empty($tStock)){
                                $insert = $db->insert($general->table(13),array('pID'=>$p['pID'],'bID'=>$bID));
                                if($insert==false){$error=__LINE__;}
                                $tStock = $db->getRowData($general->table(13),'where pID='.$p['pID'].' and bID='.$bID);
                                if(empty($tStock)){$error=__LINE__;}
                            }
                            $stData = $erp->productStockByID($p['pID'],$bID);
                            $cQ     = $stData-$p['quantity'];
                            $stUp   =$erp->productStockUpdate($stData,$cQ,array('pID'=>$p['pID'],'bID'=>$bID));
                            if($stUp==true){
                                $stockLog=$erp->productStockLogCreate($p['pID'],$bID,PRODUCT_ST_CH_BY_SELL,$sID,$p['quantity'],$sell_billing_date,$sell_delivery_date);
                                if($stockLog==false){$error=__LINE__;}
                            }
                        }else{break;SetMessage(66);$error=__LINE__;}
                    }
                    if(!isset($error)){
                        if($with_delivery==1){
                            $bInvPrf=$db->get_data($general->table(39),'bID',$bID,'bInvPrf');
                            $maxID=$db->maxID($general->table(55),'dID')+1;
                            $data=array(
                                'sID'       => $sID,
                                'dTime'     => TIME,
                                'dInvoiceId'=> $bInvPrf.'-DL'.str_pad($maxID,5,0,STR_PAD_LEFT),
                                'dType'     => DELIVERY_STATUS_FULL_DRAFT
                            );
                            $erp->arrayUserInfoAdd($data);
                            $dID=$db->insert($general->table(55),$data,'getId');
                            if($dID==true){
                                foreach($products as $k=>$p){
                                    $dProducts[$p['pID']]= array(
                                        'dID'     => $dID,
                                        'pID'     => $p['pID'],
                                        'ddQty'   => $p['quantity']
                                    );
                                }
                                foreach($dPrSerials as $pID=>$psp){
                                    foreach($psp as $ps){
                                        $sNp[]=array(
                                            'dID'   => $dID,
                                            'pID'   => $pID,
                                            'srlNo' => $ps['s'],
                                            'pO'    => $ps['p']
                                        );
                                    }
                                }
                                $update=$erp->deliveryFullUpdate($sID,$dID,'',$cus_cont_person,'','','Delivery with Sale',$dProducts,$sNp);
                                if($update==false){$error=$error=__LINE__;SetMessage(66);}
                            }else{$error=$error=__LINE__;SetMessage(66);}
                        }
                    }
                    if(!isset($error)){
                        if(empty($sl)){SetMessage(63,'customer ledger ID');$error=__LINE__;}
                        if(!isset($error)){
                            $ledgerBanalce=$erp->accLedgerBalanceByID($sl['lID']);
                            $particulars = $invNumber.','.$c['cCompanyName'];
                            $lg=array($sl['lID'],$b['bSaleLedger']);
                            $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_DEBIT,$netSell,$particulars,ACCOUNT_CASH_BALANCE_PMID);
                            $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_SALSE_VCID,$invNumber,$sell_billing_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_SALE,$sID);
                            if($newVoucher==true){
                                if($sell_f_paid>0){
                                    $lg=array($sl['lID'],$b['bCashLedger']);
                                    $nvInfo=$erp->accNewOpeningVoucherInformationCreate(ACCOUNT_COLUMN_TYPE_CREDIT,$sell_f_paid,$particulars,ACCOUNT_CASH_BALANCE_PMID);
                                    $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_SALSE_VCID,$invNumber,$sell_billing_date,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','No',VE_TYPE_SALE_CASH_PAY,$sID);
                                    if($newVoucher==false){SetMessage(66);$error=__LINE__;}
                                }
                            }
                            else{SetMessage(66);$error=__LINE__;}
                            if(!isset($error)){
                                if($ledgerBanalce<0&&!isset($error)){
                                    $ledgerBanalce=-$ledgerBanalce;
                                    $erp->salePayment($ledgerBanalce,$c['cID']);
                                    //$error=__LINE__;
                                }
                            }
                        }
                    }
                    if(!isset($error)){
                        if(isset($draft)){
                            $where=array('sID'=>$draft['sID']);
                            $delete=$db->delete($general->table(47),$where);
                            if(!$delete){$error=__LINE__;}
                        }
                        $np=1;SetMessage(80);}
                }else{$error=__LINE__;SetMessage(66);}
            }

        }
    }
    //    if(!isset($error)){$error=__LINE__;}
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
        mysqli_query($GLOBALS['connection'],$ac);
    }
    if($save_type!='draft'){
        if(isset($trStart)){
            if(!isset($error)){$sID=@$invNumber;}
        }
    }
    if(!isset($sID)){$sID='none';}
    if(isset($np)&&!isset($error)){echo 's|'.$sID.'|';}else{echo 'e|'.$sID.'|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
