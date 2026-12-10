<?php
    class ERP{
        private $db;
        private $general;
        function __construct(){
            $this->db = new DB();
            $this->general = new General();
        }
        /**
        * Get All User without developer user ID
        * @param $query (int) if need any query include there without where and start with and example (and bID=6)
        * @return no return
        */
        public function allUsers($query=''){
            return $this->db->selectAll($this->general->table(17),'where rlID!='.SUPERADMIN_USER.' '.$query,'uID,uFullName');
        }
        public function arrayUserInfoAdd(&$array){
            $array['createdBy']=UID;
            $array['createdOn']=TIME;
            $array['modifiedBy']=UID;
            $array['modifiedOn']=TIME;
        }
        public function accLedgerInfoByID($lID,$echo='No'){return $this->db->get_rowData($this->general->table(64),'lID',$lID,$echo);}
        public function accLedgerInfoBycode($lCode){return $this->db->get_rowData($this->general->table(64),'lCode',$lCode);}
        public function accLedgerBalanceByID($lID){
            $balance=$this->db->fetchQuery("select le.lID,sum((le.leAmountDr)-(le.leAmountCr)) as balance from acc_ledger_entry le where le.lID=".$lID." group by le.lID");
            return (float)$balance[0]['balance'];
        }
        public function accVCInfoBycode($vcID){return $this->db->get_rowData($this->general->table(65),'vcID',$vcID);}
        public function accVoucherInfoByID($veID,$echo='No'){return $this->db->get_rowData($this->general->table(59),'veID',$veID,$echo);}
        public function accVoucherInfoBycode($veCode,$echo='No'){return $this->db->get_rowData($this->general->table(59),'veCode',$veCode,$echo);}
        public function accLedgerNameByID($lID){return $this->db->get_data($this->general->table(64),'lID',$lID,'lTitle');}
        /**
        * Set the block dimensions accounting for page breaks and page/column fitting
        * @param $bID (int) Branch ID
        * @param $vcID (int) Voucher Category
        * @param $refID (int)/(string) custom string for easy track
        * @param $acc_date (int) transection custome date
        * @param $lg (array) Ledger id which affected by this voucher
        * @param $pms (array) Payment methods of each transection
        * @param $prs (array) Particulars of each transection
        * @param $dr (array) Debit balance of each transection
        * @param $cr (array) Credit balance of each transection
        * @param $opening = No (string). when Yes then all $dr and $cr is 0.00
        * @param $newTransection (string) when Yes call $this->db->transactionStart()
        * @param $veType (int) if voucher auto generate then for track type
        * @param $veRef (int) track ID like $sID / $purID / $srID / $prID no etc
        * @return no return
        */
        public function accNewVoucherCreate($bID,$vcID,$refID,$acc_date,$lg,$pms,$prs,$dr,$cr,$opening='No',$newTransection='Yes',$veType=0,$veRef=0){
            $totalDr=array();
            $totalCr=array();
            $vDatas=array();
            for($i=0;$i<count($lg);$i++){
                $lID=intval($lg[$i]);
                $pmID=intval($pms[$i]);
                if($refID=='voucher_id'){$pr=$prs;}else{$pr=($prs[$i]!='none')?$prs[$i]:'';}
                //                $pr=($prs[$i]!='none')?$prs[$i]:'';
                $cDr=floatval($dr[$i]);
                $cCr=floatval($cr[$i]);
                $l=$this->accLedgerInfoByID($lID);
                if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
                else{
                    $lb=$l['bID'];
                    if(!isset($totalCr[$lb]))$totalCr[$lb]=0;
                    if(!isset($totalDr[$lb]))$totalDr[$lb]=0;
                    $pm=$this->accPMInfoByID($pmID);
                    if(empty($pm)){SetMessage(63,'Payment mode for '.$l['lTitle']);$error=__LINE__;}
                    if($opening!='Yes'){
                        if($opening=='Op'){$totalDr[$lb]+=$cDr;$totalCr[$lb]+=$cCr;}
                        else{
                            if($cCr==0){if($cDr!=0){$totalDr[$lb]+=$cDr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                            if($cDr==0){if($cCr!=0){$totalCr[$lb]+=$cCr;}else{SetMessage(63,'Amount for '.$l['lTitle']);$error=__LINE__;}}
                        }
                    }else{$cDr=0;$cCr=0;}
                    $vDatas[]=array(
                        'lID'           => $lID,
                        'pmID'          => $pmID,
                        'leAmountDr'    => $cDr,
                        'leAmountCr'    => $cCr,
                        'leParticulars' => $pr
                    );
                }
            }
            if($opening!='Yes'&&$opening!='Op'){
                if(empty($totalCr)){SetMessage(124);$error=__LINE__;}
                else{
                    //$i=0;
                    foreach($totalCr as $i=>$v){
                        if($totalCr[$i]>0){
                            if($totalCr[$i]!=$totalDr[$i]){SetMessage(125);$error=__LINE__;}
                        }else{SetMessage(124);$error=__LINE__;}
                        $i++;
                    }
                }
            }
            if(!isset($error)){
                $b=$this->branchInfoByID($bID);
                $veCode=($this->db->maxID($this->general->table(59),'veID'))+1;
                $veCode=$b['bInvPrf'].'-'.str_pad($veCode,4,0,STR_PAD_LEFT);
                if($refID=='voucher_id'){$refID=$veCode;}
                $data=array(
                    'bID'       => $bID,
                    'veCode'    => $veCode,
                    'vcID'      => $vcID,
                    'refID'     => $refID,
                    'veTime'    => $acc_date,
                    'veType'    => $veType,
                    'veRef'     => $veRef
                );
                $this->arrayUserInfoAdd($data);
                if($newTransection=='Yes'){$trStart=$this->db->transactionStart();}
                $veID=$this->db->insert($this->general->table(59),$data,'getId');
                if($veID!=false){
                    foreach($vDatas as $vd){
                        $vd['veID']     = $veID;
                        $this->arrayUserInfoAdd($vd);
                        $insert=$this->db->insert($this->general->table(60),$vd);
                        if($insert==false){SetMessage(66);$error=__LINE__;}
                    }
                }else{SetMessage(66);$error=__LINE__;}
            }
            if(isset($trStart)){
                if(!isset($error)){
                    $ac='COMMIT';
                    if($opening!='Yes'&&$opening!='Op'){SetMessage(126);}
                }else{$ac='ROLLBACK';}
                mysqli_query($GLOBALS['connection'],$ac);
            }
            if(isset($error)){if(SHOW_ERROR_LINE=='Yes'){SetMessage(63,'Error No : erp '.$error);}}
            if(!isset($error)){return true;}else{return false;}
        }
        /**
        * Set the block dimensions accounting for page breaks and page/column fitting
        * @param $column_type (int) Possible Value ACCOUNT_COLUMN_TYPE_DEBIT / ACCOUNT_COLUMN_TYPE_CREDIT.
        * @param $op_bal (float) Amount of transection.
        * @param $prs (string) Particulars.
        * @param $pms (int) payment method
        * @return array(pms,prs,dr,cr)
        */
        public function accNewOpeningVoucherInformationCreate($column_type,$op_bal,$prs='Opening balance',$pms=ACCOUNT_OPENING_BALANCE_PMID){
            $pms=array($pms,$pms);
            $prs=array($prs,$prs);
            if($column_type==ACCOUNT_COLUMN_TYPE_DEBIT){
                $dr=array($op_bal,0);
                $cr=array(0,$op_bal);
            }
            else{
                $dr=array(0,$op_bal);
                $cr=array($op_bal,0);
            }
            return array('pms'=>$pms,'prs'=>$prs,'dr'=>$dr,'cr'=>$cr);
        }
        public function accPMInfoByID($pmID,$echo='No'){return $this->db->get_rowData($this->general->table(67),'pmID',$pmID,$echo);}
        public function accChartOfAccountsTitleByID($caID){return $this->db->get_data($this->general->table(62),'caID',$caID,'caTitle');}
        public function accSettingsValueByKey($key){return $this->db->get_data($this->general->table(66),'asKey',$key,'asVal');}
        public function brandNameByID($bID){ return $this->db->get_data($this->general->table(39),'bID',$bID,'bName');}
        public function countryNameByID($conId){ return $this->db->get_data($this->general->table(4),'conId',$conId,'conName');}
        public function createTrnID($trType){
            $trType=strtoupper($trType);
            if($trType=='D'){$dt=11;}//D=deposit;
            elseif($trType=='S'){$dt=22;}//S=sell payment;
            elseif($trType=='R'){$dt=33;}//R=Deposit Return;
            elseif($trType=='P'){$dt=44;}//P=Distributor due payment
            else{$dt=00;}
            $st = time().rand(0,9).rand(0,9).rand(0,9);
            while($this->db->check_available($this->general->table(27),"where trID='".$dt.$st."'")==false){
                $st = time().rand(0,9).rand(0,9).rand(0,9);
            }
            return $dt.$st;
        }
        public function cityNameByID($ctId){ return $this->db->get_data($this->general->table(5),'ctId',$ctId,'ctName');}
        public function categoryNameByID($PcID){ return $this->db->get_data($this->general->table(7),'pcID',$PcID,'pcTitle');}
        public function customerBalanceChangeLogeCreate($currentBalance,$changeBalance,$cID,$trID,$trType,$refID=''){
            if($trType==BALANCE_CHANGE_BY_DEPOSIT){$nextBalance=$currentBalance+$changeBalance;}
            elseif($trType==BALANCE_CHANGE_BY_SELL||$trType==BALANCE_CHANGE_BY_DEPOSIT_RETURN){$nextBalance=$currentBalance-$changeBalance;}
            if(isset($nextBalance)){
                $data = array('balance'=>$nextBalance);
                $where = array('cID'=>$cID);
                $update = $this->db->update($this->general->table(22),$data,$where);
                if($update){
                    $data = array(
                        'time'          => time(),
                        'cID'           => $cID,
                        'refID'         => $refID,
                        'trID'          => $trID,
                        'chType'        => $trType,
                        'changeBallance'=> $changeBalance,
                        'nexBalance'    => $nextBalance
                    );
                    $insert = $this->db->insert($this->general->table(28),$data);
                    if($insert){return $nextBalance;
                    }else{return 'false';}
                }else{return 'false';}
            }else{return 'false';}

        }
        public function customerDueChangeLogeCreate($currentDue,$changeDue,$cID,$trID='',$trType,$refID=''){
            if($trType==DUE_CHANGE_BY_NEW_SALE){$nextDue=$currentDue+$changeDue;}
            elseif($trType==DUE_CHANGE_BY_DUE_PAYMENT){$nextDue=$currentDue-$changeDue;}
            if(isset($nextDue)){
                $data = array('cDue'=>$nextDue);
                $where = array('cID'=>$cID);
                $update = $this->db->update($this->general->table(22),$data,$where);
                if($update){
                    $data = array(
                        'time'          => time(),
                        'cID'           => $cID,
                        'refID'         => $refID,
                        'trID'          => $trID,
                        'chType'        => $trType,
                        'changeDue'     => $changeDue,
                        'nexDue'        => $nextDue
                    );
                    $insert = $this->db->insert($this->general->table(38),$data);
                    if($insert){return $nextDue;
                    }else{return 'false';}
                }else{return 'false';}
            }else{return 'false';}

        }
        /**
        * Set the block dimensions accounting for page breaks and page/column fitting
        * @param $inputName (string) select tag name and id
        * @param $acceptBID (array) which branch are accepted
        * @param $currentValue (string) deafult '' value will be selected
        * @param $inputClassName (string) select tag class name
        * @param $required (string) deafult No. Possible value are  No,y
        * @param $script (string) deafult n. Which embed in select tag Possible value any string 
        * @param $haveSelect (string) deafult ''. have option select. Possible value any '',n. when !=n or !='' then first select option of that text
        * @return no return
        */
        public function dropdownBranch
        ($inputName,$acceptBID,$currentValue='',$inputClassName='',$required='No',$script='n',$haveSelect=''){
        ?>
        <select name="<?=$inputName?>" id="<?=$inputName?>" class="<?=$inputClassName?>" <?=($required=='y')?'required':''?> <?=($script!='n')?$script:''?> >
            <?php
                if($haveSelect!='n'){
                    if($haveSelect==''){
                    ?>
                    <option value="">Select</option>
                    <?php
                    }
                    else{
                    ?>
                    <option value=""><?=$haveSelect?></option>
                    <?php
                    }
                }
                if(!empty($acceptBID)){
                    $inputs= $this->db->selectAll($this->general->table(39),'where bID in('.implode(',',$acceptBID).') and IsActive=1 order by bOrder asc');
                    foreach($inputs as $i){
                    ?>
                    <option value="<?=$i['bID']?>" <?=$this->general->selected($currentValue,$i['bID'])?>><?=$i['bName']?></option>
                    <?php
                    }
                }
            ?>
        </select>
        <?php
        }

        public function deliveryFullUpdate($sID,$dID,$dl_ship_address,$dl_attention,$dl_delivery_by,$dl_delivery_man,$dl_comments,$dProducts,$serialArray){
            foreach($serialArray as $psp){
                $insert=$this->db->insert($this->general->table(57),$psp);
                if($insert==false){$error=__LINE__;SetMessage(66);}
            }
            if(!isset($error)){
                $data=array('sDeleviry'=>DELIVERY_STATUS_FULL_COMPLETE);
                $where=array('sID'=>$sID);
                $update=$this->db->update($this->general->table(30),$data,$where);
                if($update==false){$error=__LINE__;SetMessage(66);}
                if(!empty($dProducts)){
                    foreach($dProducts as $dp){
                        $insert=$this->db->insert($this->general->table(56),$dp);
                        if($insert==false){$error=__LINE__;break;}
                    }
                }
                $data=array(
                    'dType'         => DELIVERY_STATUS_FULL_COMPLETE,
                    'dShipAddres'   => $dl_ship_address,
                    'dAttention'    => $dl_attention,
                    'dDeliveryBy'   => $dl_delivery_by,
                    'dDeliveryMan'  => $dl_delivery_man,
                    'dComents'      => $dl_comments,
                    'dEntryTime'    => TIME
                );
                $where=array('dID' => $dID);
                $update=$this->db->update($this->general->table(55),$data,$where);
                if($update==false){$error=__LINE__;SetMessage(66);}
            }
            if(!isset($error)){return true;}else{return false;}
        }
        public function dueChangeType($type){
            if($type==DUE_CHANGE_BY_DUE_PAYMENT){
                $return = 'Payment';
            }
            elseif($type==DUE_CHANGE_BY_NEW_SALE){
                $return = 'Sale';
            }
            else{
                $return = 'Unknown';
            }
            return $return;

        }
        public function depMethodNameByID($dmID){ return $this->db->get_data($this->general->table(25),'dmID',$dmID,'dmTitle');}
        public function supplierNameByID($supID){ return $this->db->get_data($this->general->table(6),'supID',$supID,'supCompanyName');}
        public function supplierInfoByID($supID){ return $this->db->get_rowData($this->general->table(6),'supID',$supID);}
        public function supplierInfoBylCode($lCode){ return $this->db->get_rowData($this->general->table(6),'lCode',$lCode);}
        public function customerNameByID($cID){ return $this->db->get_data($this->general->table(22),'cID',$cID,'cCompanyName');}
        public function customerInfoByID($cID){ return $this->db->get_rowData($this->general->table(22),'cID',$cID);}
        public function customerCatByID($ccID){ return $this->db->get_rowData($this->general->table(40),'ccID',$ccID);}
        public function customerCtByID($ctId){ return $this->db->get_rowData($this->general->table(5),'ctId',$ctId);}
        public function customerInfoBylCode($lCode){ return $this->db->get_rowData($this->general->table(22),'lCode',$lCode);}
        public function branchInfoByID($bID,$echo='No'){ return $this->db->get_rowData($this->general->table(39),'bID',$bID,$echo);}
        public function getTotalDelivery($sID){
            $del=$this->db->selectAll($this->general->table(56),'where sID='.$sID.' group by pID','pID,sum(ddQty) as total');
            $this->general->arrayIndexChange($del,'pID');
            return $del;

        }
        public function getSalePrice($pID,$prcID){
            $price=$this->db->getRowData($this->general->table(23),'where pID='.$pID.' and prcID='.$prcID);
            if(!empty($price)){$r=intval($price['salePrice']);}else{$r=0;}return $r;
        }
        public function branchNameByID($bID){ return $this->db->get_data($this->general->table(39),'bID',$bID,'bName');}
        public function userRoleNameByID($rlID){ return $this->db->get_data($this->general->table(20),'rlID',$rlID,'rlTitle');}
        public function userNameByID($uID){ return $this->db->get_data($this->general->table(17),'uID',$uID,'uFullName');}
        public function userInfoByID($uID){ return $this->db->get_rowData($this->general->table(17),'uID',$uID);}
        public function productNameByID($pID){ return $this->db->get_data($this->general->table(8),'pID',$pID,'pName');}
        public function productInfoByID($pID){ return $this->db->get_rowData($this->general->table(101),'pID',$pID);}
        public function productStockByID($pID,$bID){
            $stockData = $this->db->getRowData($this->general->table(13),'where pID='.$pID.' and bID='.$bID);
            return intval($stockData['currentQuantity']);
        }
        public function productRsvStockByID($pID,$bID){
            $stockData = $this->db->getRowData($this->general->table(51),'where pID='.$pID.' and bID='.$bID);
            return intval($stockData['currentQuantity']);
        }
        public function productStockLogCreate($pID,$bID,$chType,$refID,$chStock,$orderDate,$actionDate){
            if(
                $chType==PRODUCT_ST_CH_BY_PURCHASE_RETURN||
                $chType==PRODUCT_ST_CH_BY_SELL||
                $chType==PRODUCT_ST_CH_BY_TRANSFER_OUT||
                $chType==PRODUCT_STOCK_OUT||
                $chType==PRODUCT_ST_CH_BY_RESERVE_IN
            ){$chStock=-$chStock;}
            $data = array(
                'pID'           => $pID,
                'bID'           => $bID,
                'changeType'    => $chType,
                'refID'         => $refID,
                'changeStock'   => $chStock,
                'orderDate'     => $orderDate,
                'actionDate'    => $actionDate,
                'entryTime'     => TIME
            );
            $insert=$this->db->insert($this->general->table(33),$data);
            if($insert){return true;}else{return false;}
        }
        public function productStockUpdate($crStock,$cQ,$where){
            $sData = array(
                'previousQuantity'  => $crStock,
                'currentQuantity'   => $cQ,
                'lastUpdate'        => TIME
            );
            $update=$this->db->update($this->general->table(13),$sData,$where);
            if($update){return true;}else{return false;}
        }
        public function productRsvStockUpdate($Quantity,$where){
            $sData = array('currentQuantity'=> $Quantity,'lastUpdate'=> TIME);
            $update=$this->db->update($this->general->table(51),$sData,$where);
            if($update){return true;}else{return false;}
        }
        public function productRsvDetailsCreate($pID,$bID,$orderDate,$requireDate,$stockIn,$entryBy,$srdRemarks){
            $data = array(
                'pID'           => $pID,
                'bID'           => $bID,
                'orderDate'     => $orderDate,
                'requireDate'   => $requireDate,
                'srdRemarks'    => $srdRemarks,
                'stockIn'       => $stockIn,
                'entryBy'       => $entryBy,
                'entryTime'     => TIME
            );
            $srdID=$this->db->insert($this->general->table(52),$data,'getId');
            if($srdID){return $srdID;}else{return false;}
        }
        public function productRsvDetailsUpdate($srdID,$stockOut,$srdRemarks){
            $data = array(
                'stockOut'      => $stockOut,
                'srdRemarks'    => $srdRemarks
            );
            $where=array('srdID'=>$srdID);
            $update=$this->db->update($this->general->table(52),$data,$where);
            if($update){return true;}else{return false;}
        }
        public function productRsvStockLogCreate($srdID,$changeType,$changeStock,$createdBy,$srdlRemarks){
            if($changeType==PRODUCT_ST_CH_BY_RESERVE_OUT)$changeStock=-$changeStock;
            $data = array(
                'srdID'         => $srdID,
                'changeType'    => $changeType,
                'changeStock'   => $changeStock,
                'srdlRemarks'   => $srdlRemarks,
                'createdBy'     => $createdBy,
                'createdOn'     => TIME
            );
            $insert=$this->db->insert($this->general->table(53),$data);
            if($insert){return true;}else{return false;}
        }
        public function productAllSalePrice($pID,$prCat=array(),$float=''){
            $price=array();
            $prices=$this->db->selectAll($this->general->table(23),'where pID='.$pID);
            $this->general->arrayIndexChange($prices,'prcID');
            //            print_r($prices);
            if(empty($prCat)){$prCat=$this->db->selectAll($this->general->table(41));}
            foreach($prCat as $pr){
                $prcID=$pr['prcID'];
                if(array_key_exists($prcID,$prices)){$pp=$prices[$prcID]['salePrice'];}else{$pp=0.00;}
                if($float=='f'){$prices[$prcID]=(float)$pp;}else{$prices[$prcID]=number_format($pp,2);}
            }
            return $prices;
        }
        public function sellPaymentType($type){
            if($type==SELL_PAYMENT_TYPE_ADJUST){
                $return = 'Adjust';
            }
            elseif($type==SELL_PAYMENT_TYPE_CASH){
                $return = 'Cash';
            }
            else{
                $return = 'Unknown';
            }
            return $return;

        }
        public function subModules($cmId){
            $mSlug = $this->db->get_data($this->general->table(1),'cmId',$cmId,'cmSlug');
            $subModuls = $this->db->spSelectAll($this->general->table(1),'cmParent',$cmId);
            foreach($subModuls as $s){
            ?><a href="?<?=MODULE_URL?>=<?=$mSlug?>&<?=SUB_MODULE_URL?>=<?=$s['cmSlug']?>" class="btn btn-info"><?=$s['cmTitle']?></a><?php
            }
        }
        public function leftMenuLiCreate($cmId,$slug,$title,$currentSlug=''){
            if($slug!='javascript:void();'){$rs = '?'.MODULE_URL.'='.$slug;}else{$rs=$slug;}
            if($this->db->modulePermission($cmId)==true){?><li><a href="<?=$rs?>" <?=($currentSlug==$rs)?'class="subactive"':''?>><?=$title?></a></li><?php }
        }
        public function teretoryCustomerCID($toID){
            $customers = $this->db->selectAll($this->general->table(22),'where toID='.$toID,'cID');
            $cIDs=array();if(!empty($customers)){foreach($customers as $cu){$cIDs[$cu['cID']]=$cu['cID'];}}
            return $cIDs;

        }
        public function accColumnNameSelectOption($currentVal,$name,$class='',$script=''){
        ?>
        <select name="<?=$name?>" id="<?=$name?>" class="<?=$class?> search_select_drop" <?=$script?>>
            <option value="<?=ACCOUNT_COLUMN_TYPE_DEBIT?>" <?=$this->general->selected(ACCOUNT_COLUMN_TYPE_DEBIT,$currentVal)?>><?=$this->accColumnNameById(ACCOUNT_COLUMN_TYPE_DEBIT)?></option>
            <option value="<?=ACCOUNT_COLUMN_TYPE_CREDIT?>" <?=$this->general->selected(ACCOUNT_COLUMN_TYPE_CREDIT,$currentVal)?>><?=$this->accColumnNameById(ACCOUNT_COLUMN_TYPE_CREDIT)?></option>
        </select>
        <?php
        }
        public function accColumnValidityCheck($columnName){if($columnName==ACCOUNT_COLUMN_TYPE_CREDIT||$columnName==ACCOUNT_COLUMN_TYPE_DEBIT)return true;else return false;}
        public function accColumnNameById($columnID){
            if($columnID==ACCOUNT_COLUMN_TYPE_CREDIT){return 'Credit';}
            elseif($columnID==ACCOUNT_COLUMN_TYPE_DEBIT){return 'Debit';}
            else{return 'Unknown';}
        }
        public function accNewLedger($caID,$bID,$bInvPrf,$title,$location){
            $lc=$this->db->maxID($this->general->table(64),'lID');
            $lc++;
            $lCode = $bInvPrf.'-L'.str_pad($lc,5,0,STR_PAD_LEFT);
            $data = array(
                'lCode'         => $lCode,
                'caID'          => $caID,
                'bID'           => $bID,
                'lTitle'        => $title,
                'lLocation'     => $location
            );
            $this->arrayUserInfoAdd($data);
            $insert=$this->db->insert($this->general->table(64),$data,'getId');
            if($insert==true){return $lCode;}else{return false;}
        }
        public function permissionSetForModule($uID,$cmId,$st,$bID){
            if($st==1){
                $data = array('uID'=>$uID,'cmId'=>$cmId,'bID'=>$bID);
                $this->db->delete($this->general->table(29),$data);
                $insert = $this->db->insert($this->general->table(29),$data);
            }
            else{
                $where = array('uID'=>$uID,'cmId'=>$cmId,'bID'=>$bID);
                $this->db->delete($this->general->table(29),$where);
            }
        }
        public function permissionSetForPermission($uID,$perID,$st,$bID){
            if($st==1){
                $data = array('uID'=>$uID,'perID'=>$perID,'bID'=>$bID);
                $this->db->delete($this->general->table(21),$data);
                $insert = $this->db->insert($this->general->table(21),$data);
            }
            else{
                $where = array('uID'=>$uID,'perID'=>$perID,'bID'=>$bID);
                $this->db->delete($this->general->table(21),$where);
            }
        }
        public function deliveryNameByID($deliveryID){
            if($deliveryID==DELIVERY_STATUS_FULL_COMPLETE||$deliveryID==DELIVERY_STATUS_FULL_DRAFT){$r='Full';}
            elseif($deliveryID==DELIVERY_STATUS_PARTIAL_DRAFT||$deliveryID==DELIVERY_STATUS_PARTIAL_COMPLETE){$r='Partial';}
            else{$r='Unknown';}
            return $r;
        }
        public function profitPTGCalculate($totalCost,$gross){
            if($gross==0||$totalCost==0){
                return 0;
            }else{
                return ($gross/$totalCost)*100;
            }
        }
        public function profitSummeryTotalArray(){$to=array('gross'=>0,'due'=>0,'pay'=>0,'cost'=>0,'total'=>0,'grandTotal'=>0,'vatNtax'=>0);return $to;}
        public function saleSummeryTotalArray(){$to=array('due'=>0,'pay'=>0,'total'=>0,'grandTotal'=>0,'vatNtax'=>0);return $to;}
        public function purchaseSummeryTotalArray(){$to=array('due'=>0,'purPay'=>0,'total'=>0);return $to;}
        public function profitSummeryCommonTH($jvFunctionName,$sby='',$ord=''){
            $this->general->sortingTh('SALES',$jvFunctionName,'sb_sl',$sby,$ord);
            $this->general->sortingTh('VAT & TAX',$jvFunctionName,'sb_vt',$sby,$ord);
            $this->general->sortingTh('PAYABLDE',$jvFunctionName,'sb_pb',$sby,$ord);
            $this->general->sortingTh('PAID',$jvFunctionName,'sb_pd',$sby,$ord);
            $this->general->sortingTh('DUE',$jvFunctionName,'sb_du',$sby,$ord);
            $this->general->sortingTh('COST',$jvFunctionName,'sb_cs',$sby,$ord);
            $this->general->sortingTh('GROSS',$jvFunctionName,'sb_gr',$sby,$ord);
            $this->general->sortingTh('PTG',$jvFunctionName,'sb_pt',$sby,$ord);
        }
        public function profitSummeryCommonTD(&$to,$ap){
        ?>
        <td class="amount_td"><?=number_format($ap['grandTotal'],2)?></td>
        <td class="amount_td"><?=number_format($ap['vatNtax'],2)?></td>
        <td class="amount_td"><?=number_format($ap['total'],2)?></td>
        <td class="amount_td"><?=number_format($ap['sPay'],2)?></td>
        <td class="amount_td"><?=number_format($ap['due'],2)?></td>
        <td class="amount_td"><?=number_format($ap['totalCost'],2)?></td>
        <td class="amount_td"><?=number_format($ap['gross'],2)?></td>
        <td class="amount_td"><?=number_format($ap['ptg'],2)?>%</td>
        <?php
            $to['gross']+=$ap['gross'];$to['due']+=$ap['due'];$to['pay']+=$ap['sPay'];$to['cost']+=$ap['totalCost'];$to['total']+=$ap['total'];$to['grandTotal']+=$ap['grandTotal'];$to['vatNtax']+=$ap['vatNtax'];
            return $to;
        }
        public function jsonProfitSummeryCommonTH($haveComma='',$customWith='no'){
            $rt='';
            $rt.='"z":[{"t":"Sales","sby":"sb_sl","pw":"20","class":"amount_td"}],';
            $rt.='"y":[{"t":"Vat & Tax","sby":"sb_vt","pw":"17","class":"amount_td"}],';
            $rt.='"x":[{"t":"Payable","sby":"sb_pb","pw":"20","class":"amount_td"}],';
            $rt.='"w":[{"t":"Paid","sby":"sb_pd","pw":"20","class":"amount_td"}],';
            $rt.='"v":[{"t":"Due","sby":"sb_du","pw":"20","class":"amount_td"}],';
            $rt.='"u":[{"t":"Cost","sby":"sb_co","pw":"20","class":"amount_td"}],';
            $rt.='"t":[{"t":"Gross","sby":"sb_gr","pw":"20","class":"amount_td"}],';
            $rt.='"s":[{"t":"Ptg","sby":"sb_pt","pw":"15","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonProfitDetailsCommonTH($haveComma='',$customWith='no'){
            $rt='';
            $rt.='"z":[{"t":"Sales","sby":"sb_sl","pw":"20","class":"amount_td"}],';
            $rt.='"y":[{"t":"VT&TX","sby":"sb_vt","pw":"17","class":"amount_td"}],';
            $rt.='"x":[{"t":"Payable","sby":"sb_pb","pw":"20","class":"amount_td"}],';
            $rt.='"w":[{"t":"Paid","sby":"sb_pd","pw":"20","class":"amount_td"}],';
            $rt.='"v":[{"t":"Due","sby":"sb_du","pw":"20","class":"amount_td"}],';
            $rt.='"u":[{"t":"Cost","sby":"sb_cs","pw":"20","class":"amount_td"}],';
            $rt.='"t":[{"t":"Gross","sby":"sb_gr","pw":"20","class":"amount_td"}],';
            $rt.='"s":[{"t":"Ptg","sby":"sb_pt","pw":"15","class":"amount_td"}]'.$haveComma;
            return $rt;
        }

        public function jsonProfitSummeryCommonDfTH($haveComma='',$customWith='no'){
            $rt='';
            $rt.='"z":[{"t":"Sales","sby":"sb_sl","pw":"20","class":"amount_td"}],';
            $rt.='"u":[{"t":"Cost","sby":"sb_cs","pw":"20","class":"amount_td"}],';
            $rt.='"t":[{"t":"Gross","sby":"sb_gr","pw":"20","class":"amount_td"}],';
            $rt.='"s":[{"t":"Ptg","sby":"sb_pt","pw":"15","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonSaleSummeryCommonTH($haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"Sales","sby":"sb_sl","pw":"25","class":"amount_td"}],';
            $rt.='"y":[{"t":"Vat & Tax","sby":"sb_vt","pw":"25","class":"amount_td"}],';
            $rt.='"x":[{"t":"Total","sby":"sb_pb","pw":"25","class":"amount_td"}],';
            $rt.='"w":[{"t":"Paid","sby":"sb_pd","pw":"25","class":"amount_td"}],';
            $rt.='"v":[{"t":"Due","sby":"sb_du","pw":"25","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonPurchaseSummeryCommonTH($haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"Purchase","pw":"20","class":"amount_td"}],';
            $rt.='"w":[{"t":"Paid","pw":"20","class":"amount_td"}],';
            $rt.='"v":[{"t":"Due","pw":"20","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonSaleSummeryCommonTD(&$to,$ap,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($ap['grandTotal'],2).'"}],';
            $rt.='"y":[{"t":"'.number_format($ap['vatNtax'],2).'"}],';
            $rt.='"x":[{"t":"'.number_format($ap['total'],2).'"}],';
            $rt.='"w":[{"t":"'.number_format($ap['sPay'],2).'"}],';
            $rt.='"v":[{"t":"'.number_format($ap['due'],2).'"}]'.$haveComma;

            $to['due']+=$ap['due'];$to['pay']+=$ap['sPay'];$to['total']+=$ap['total'];$to['grandTotal']+=$ap['grandTotal'];$to['vatNtax']+=$ap['vatNtax'];
            return $rt;
        }
        public function jsonPurchaseSummeryCommonTD(&$to,$ap,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($ap['total'],2).'"}],';
            $rt.='"w":[{"t":"'.number_format($ap['purPay'],2).'"}],';
            $rt.='"v":[{"t":"'.number_format($ap['due'],2).'"}]'.$haveComma;

            $to['due']+=$ap['due'];$to['purPay']+=$ap['purPay'];$to['total']+=$ap['total'];
            return $rt;
        }
        public function jsonProfitSummeryCommonTD(&$to,$ap,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($ap['grandTotal'],2).'"}],';
            $rt.='"y":[{"t":"'.number_format($ap['vatNtax'],2).'"}],';
            $rt.='"x":[{"t":"'.number_format($ap['total'],2).'"}],';
            $rt.='"w":[{"t":"'.number_format($ap['sPay'],2).'"}],';
            $rt.='"v":[{"t":"'.number_format($ap['due'],2).'"}],';
            $rt.='"u":[{"t":"'.number_format($ap['totalCost'],2).'"}],';
            $rt.='"t":[{"t":"'.number_format($ap['gross'],2).'"}],';
            $rt.='"s":[{"t":"'.number_format($ap['ptg'],2).'%"}]'.$haveComma;

            $to['gross']+=$ap['gross'];$to['due']+=$ap['due'];$to['pay']+=$ap['sPay'];$to['cost']+=$ap['totalCost'];$to['total']+=$ap['total'];$to['grandTotal']+=$ap['grandTotal'];$to['vatNtax']+=$ap['vatNtax'];
            return $rt;
        }

        public function jsonProfitDetailsCommonTD(&$to,$ap,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($ap['grandTotal'],2).'"}],';
            $rt.='"y":[{"t":"'.number_format($ap['vatNtax'],2).'"}],';
            $rt.='"x":[{"t":"'.number_format($ap['total'],2).'"}],';
            $rt.='"w":[{"t":"'.number_format($ap['sPay'],2).'"}],';
            $rt.='"v":[{"t":"'.number_format($ap['due'],2).'"}],';
            $rt.='"u":[{"t":"'.number_format($ap['totalCost'],2).'"}],';
            if($ap['gross']<0){$rt.='"t":[{"t":"'.number_format($ap['gross'],2).'","class":"red"}],';}
            else{$rt.='"t":[{"t":"'.number_format($ap['gross'],2).'"}],';}
            if($ap['ptg']<0){$rt.='"s":[{"t":"'.number_format($ap['ptg'],2).'%","class":"red"}]'.$haveComma;}
            else{$rt.='"s":[{"t":"'.number_format($ap['ptg'],2).'%"}]'.$haveComma;}
            $to['gross']+=$ap['gross'];$to['due']+=$ap['due'];$to['pay']+=$ap['sPay'];$to['cost']+=$ap['totalCost'];$to['total']+=$ap['total'];$to['grandTotal']+=$ap['grandTotal'];$to['vatNtax']+=$ap['vatNtax'];
            return $rt;
        }

        public function jsonProfitSummeryCommonDfTD(&$to,$ap,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($ap['grandTotal'],2).'"}],';
            $rt.='"u":[{"t":"'.number_format($ap['totalCost'],2).'"}],';
            $rt.='"t":[{"t":"'.number_format($ap['gross'],2).'"}],';
            $rt.='"s":[{"t":"'.number_format($ap['ptg'],2).'%"}]'.$haveComma;

            $to['gross']+=$ap['gross'];$to['cost']+=$ap['totalCost'];$to['grandTotal']+=$ap['grandTotal'];
            return $rt;
        }
        public function jsonPurchaseSummeryTotalTD($to,$haveComma=''){
            $rt='';
            $rt.='"x":[{"t":"'.number_format($to['total'],2).'","class":"amount_td"}],';
            $rt.='"w":[{"t":"'.number_format($to['purPay'],2).'","class":"amount_td"}],';
            $rt.='"v":[{"t":"'.number_format($to['due'],2).'","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonSaleSummeryTotalTD($to,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($to['grandTotal'],2).'","class":"amount_td"}],';
            $rt.='"y":[{"t":"'.number_format($to['vatNtax'],2).'","class":"amount_td"}],';
            $rt.='"x":[{"t":"'.number_format($to['total'],2).'","class":"amount_td"}],';
            $rt.='"w":[{"t":"'.number_format($to['pay'],2).'","class":"amount_td"}],';
            $rt.='"v":[{"t":"'.number_format($to['due'],2).'","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function jsonProfitSummeryTotalTD($to,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($to['grandTotal'],2).'","class":"amount_td"}],';
            $rt.='"y":[{"t":"'.number_format($to['vatNtax'],2).'","class":"amount_td"}],';
            $rt.='"x":[{"t":"'.number_format($to['total'],2).'","class":"amount_td"}],';
            $rt.='"w":[{"t":"'.number_format($to['pay'],2).'","class":"amount_td"}],';
            $rt.='"v":[{"t":"'.number_format($to['due'],2).'","class":"amount_td"}],';
            $rt.='"u":[{"t":"'.number_format($to['cost'],2).'","class":"amount_td"}],';
            $rt.='"t":[{"t":"'.number_format($to['gross'],2).'","class":"amount_td"}],';
            $rt.='"s":[{"t":"'.number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2).'%","class":"amount_td"}]'.$haveComma;
            return $rt;
        }

        public function jsonProfitDetailsTotalTD($to,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($to['grandTotal'],2).'","class":"amount_td"}],';
            $rt.='"y":[{"t":"'.number_format($to['vatNtax'],2).'","class":"amount_td"}],';
            $rt.='"x":[{"t":"'.number_format($to['total'],2).'","class":"amount_td"}],';
            $rt.='"w":[{"t":"'.number_format($to['pay'],2).'","class":"amount_td"}],';
            $rt.='"v":[{"t":"'.number_format($to['due'],2).'","class":"amount_td"}],';
            $rt.='"u":[{"t":"'.number_format($to['cost'],2).'","class":"amount_td"}],';
            $rt.='"t":[{"t":"'.number_format($to['gross'],2).'","class":"amount_td"}],';
            $rt.='"s":[{"t":"'.number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2).'%","class":"amount_td"}]'.$haveComma;
            return $rt;
        }

        public function jsonProfitSummeryTotalDfTD($to,$haveComma=''){
            $rt='';
            $rt.='"z":[{"t":"'.number_format($to['grandTotal'],2).'","class":"amount_td"}],';
            $rt.='"u":[{"t":"'.number_format($to['cost'],2).'","class":"amount_td"}],';
            $rt.='"t":[{"t":"'.number_format($to['gross'],2).'","class":"amount_td"}],';
            $rt.='"s":[{"t":"'.number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2).'%","class":"amount_td"}]'.$haveComma;
            return $rt;
        }
        public function profitSummeryTotalTD($to){
        ?>
        <td class="amount_td"><b><?=number_format($to['grandTotal'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['vatNtax'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['total'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['pay'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['due'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['cost'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($to['gross'],2)?></b></td>
        <td class="amount_td"><b><?=number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2)?>%</b></td>
        <?php
        }
        public function jsonPurchaseSummeryTotal($to,$haveComma=''){
            $rt='';
            $rt.='{"a":[{"t":"<b>Purchase</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b>'.number_format($to['total'],2).'</b>","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"<b>Paid</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b>'.number_format($to['purPay'],2).'</b>","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"<b>Due</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b>'.number_format($to['due'],2).'</b>","class":"amount_td"}]}'.$haveComma;
            return $rt;
        }
        public function jsonSaleSummeryTotal($to,$haveComma=''){
            $rt='';
            $rt.='{"a":[{"t":"Sales"}],"b":[{"t":"&#58"}],"c":[{"t":"'.number_format($to['grandTotal'],2).'","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"Vat & Tax"}],"b":[{"t":"&#58"}],"c":[{"t":"'.number_format($to['vatNtax'],2).'","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"Payable"}],"b":[{"t":"&#58"}],"c":[{"t":"'.number_format($to['total'],2).'","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"Paid"}],"b":[{"t":"&#58"}],"c":[{"t":"'.number_format($to['pay'],2).'","class":"amount_td"}]},';
            $rt.='{"a":[{"t":"Due"}],"b":[{"t":"&#58"}],"c":[{"t":"'.number_format($to['due'],2).'","class":"amount_td"}]}'.$haveComma;
            return $rt;
        }
        public function jsonProfitSummeryTotal($to,$haveComma='',$forProfitDetails=''){
            $rt='';
            $rt.='{
            "a":[{"t" : "Sales"}],
            "b":[{"t" : "&#58"}],
            "c":[{"t" : "'.number_format($to['grandTotal'],2).'","class":"amount_td"}]';
            if($forProfitDetails==''){
                $rt.=',"d":[{"t" : "Paid"}],
                "e":[{"t" : "&#58"}],
                "f":[{"t" : "'.number_format($to['pay'],2).'","class":"amount_td"}]
               ';
            }
            $rt.=' },';
            if($forProfitDetails==''){
                $rt.='{
                "a":[{"t" : "Vat & Tax"}],
                "b":[{"t" : "&#58"}],
                "c":[{"t" : "'.number_format($to['vatNtax'],2).'</b>","class":"amount_td"}],
                "d":[{"t" : "Due"}],
                "e":[{"t" : "&#58"}],
                "f":[{"t" : "'.number_format($to['due'],2).'","class":"amount_td"}]
                },';

                $rt.='{
                "a":[{"t" : "Payable"}],
                "b":[{"t" : "&#58"}],
                "c":[{"t" : "'.number_format($to['total'],2).'","class":"amount_td"}]
                },';
            }
            $rt.='{
            "a" : [{"t":"Cost"}],"b" : [{"t":"&#58"}],"c" : [{"t" : "'.number_format($to['cost'],2).'","class":"amount_td"}]},';
            $rt.='{
            "a" : [{"t" : "Gross"}],"b" : [{"t" : "&#58"}],"c" : [{"t" : "'.number_format($to['gross'],2).'","class" : "amount_td"}]},';
            $rt.='{
            "a" : [{"t" : "Ptg"}],"b" : [{"t":"&#58"}],"c" : [{"t" : "'.number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2).'%</b>","class":"amount_td"}]}'.$haveComma;
            return $rt;
        }

        public function jsonProfitDetailsTotal($to,$haveComma=''){
            $rt='';
            $rt.='{
            "a":[{"t" : "Sales"}],
            "b":[{"t" : "&#58"}],
            "c":[{"t" : "'.number_format($to['grandTotal'],2).'","class":"amount_td"}],
            "d":[{"t" : "Paid"}],
            "e":[{"t" : "&#58"}],
            "f":[{"t" : "'.number_format($to['pay'],2).'","class":"amount_td"}]},
            ';
            $rt.='{
            "a":[{"t" : "VT & TX"}],
            "b":[{"t" : "&#58"}],
            "c":[{"t" : "'.number_format($to['vatNtax'],2).'","class":"amount_td"}],
            "d":[{"t" : "Due"}],
            "e":[{"t" : "&#58"}],
            "f":[{"t" : "'.number_format($to['due'],2).'","class":"amount_td"}]
            },';
            $rt.='{
            "a" : [{"t":"Payable"}],
            "b" : [{"t":"&#58"}],
            "c" : [{"t":"'.number_format($to['total'],2).'","class":"amount_td"}]},
            ';
            $rt.='{
            "a" : [{"t":"Cost"}],
            "b" : [{"t":"&#58"}],
            "c" : [{"t":"'.number_format($to['cost'],2).'","class":"amount_td"}]},
            ';
            $rt.='{
            "a" : [{"t":"Gross"}],
            "b" : [{"t":"&#58"}],
            "c" : [{"t":"'.number_format($to['gross'],2).'","class":"amount_td"}]},';
            $rt.='{
            "a" : [{"t":"Ptg"}],
            "b" : [{"t":"&#58"}],
            "c" : [{"t":"'.number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2).'%</b>","class":"amount_td"}]}'.$haveComma;
            return $rt;
        }

        public function profitSummeryTotal($to){
        ?>
        <table class="table table-striped">
            <tr>
                <td><b>SALES</b></td><td class="amount_td"><b><?=number_format($to['grandTotal'],2)?></b></td></tr>
            <tr><td><b>VAT & TAX</b></td><td class="amount_td"><b><?=number_format($to['vatNtax'],2)?></b></td></tr>
            <tr><td><b>PAYABLDE</b></td><td class="amount_td"><b><?=number_format($to['total'],2)?></b></td></tr>
            <tr><td><b>PAID</b></td><td class="amount_td"><b><?=number_format($to['pay'],2)?></b></td></tr>
            <tr><td><b>DUE</b></td><td class="amount_td"><b><?=number_format($to['due'],2)?></b></td></tr>
            <tr><td><b>COST</b></td><td class="amount_td"><b><?=number_format($to['cost'],2)?></b></td></tr>
            <tr><td><b>GROSS</b></td><td class="amount_td"><b><?=number_format($to['gross'],2)?></b></td></tr>
            <tr><td><b>PTG</b></td><td class="amount_td"><b><?=number_format($this->profitPTGCalculate($to['cost'],$to['gross']),2)?>%</b></td>
            </tr>
        </table>
        <?php
        }
        public function salePayment($currentPay,$cID){
            $allSell=$this->db->selectAll($this->general->table(30),'where netAmount!=sPay and cID='.$cID,'sID,netAmount,sPay');
            if(!empty($allSell)){
                foreach($allSell as $s){
                    $cPayable=$s['netAmount']-$s['sPay'];
                    if($cPayable>0){
                        if($cPayable>=$currentPay){
                            $data=array('sPay'=> $s['sPay']+$currentPay);
                            $br=1;
                        }
                        else{
                            $data=array('sPay'=> $s['sPay']+$cPayable);
                            $currentPay-=$cPayable; 
                        }
                        $where=array('sID'=>$s['sID']);
                        $update=$this->db->update($this->general->table(30),$data,$where);
                        if($update==false){$error=__LINE__;SetMessage(66);}
                    }
                    if(isset($br)){break;}
                }
            }
            if(!isset($error)){return true;}else{return false;}
        }
        public function purchasePayment($currentPay,$supID){
            $allPurchases=$this->db->selectAll($this->general->table(15),'where payableAmount != purPay and supID='.$supID,'purID,payableAmount,purPay');
            if(!empty($allPurchases)){
                foreach($allPurchases as $pur){
                    $cPayable=$pur['payableAmount']-$pur['purPay'];
                    if($cPayable>0){
                        if($cPayable>=$currentPay){
                            $data=array('purPay'=> $pur['purPay']+$currentPay);
                            $br=1;
                        }
                        else{
                            $data=array('purPay'=> $pur['purPay']+$cPayable);
                            $currentPay-=$cPayable; 
                        }
                        $where=array('purID'=>$pur['purID']);
                        $update=$this->db->update($this->general->table(15),$data,$where);
                        if($update==false){$error=__LINE__;SetMessage(66);}
                    }
                    if(isset($br)){break;}
                }
            }
            if(!isset($error)){return true;}else{return false;}
        }
        
        public function voucherRemove($veID,$actionType=VE_MANUAL_REMOVE,$newTransection=''){
            $v=$this->accVoucherInfoByID($veID);
            $ledgers=$this->db->selectAll($this->general->table(60),'where veID='.$veID);
            $chAmount=array();
            foreach($ledgers as $le){
                $chAmount[$le['lID']]=array(
                    'leAmountDr'=> $le['leAmountDr'],
                    'leAmountCr'=> $le['leAmountCr']
                );
            }
            if($newTransection=='Yes'){$trStart=$this->db->transactionStart();}
            foreach($chAmount as $lID=>$d){
                $l=$this->accLedgerInfoByID($lID);
                if($l['caID']==CHART_OF_ACCOUNT_RECEIVABLE&&$d['leAmountCr']!=0){
                    $c=$this->customerInfoBylCode($l['lCode']);
                    $currentPay=$d['leAmountCr'];
                    if(!empty($c)){
                        $allSell=$this->db->selectAll($this->general->table(30),'where sPay>0 and cID='.$c['cID'].' order by sID desc','sID,sPay');
                        if(!empty($allSell)){
                            foreach($allSell as $s){
                                $sPay=$s['sPay'];
                                if($sPay>0){
                                    if($sPay>=$currentPay){
                                        $data=array('sPay'=>($sPay-$currentPay));
                                        $br=1;
                                    }
                                    else{
                                        $data=array('sPay'=>0);
                                        $currentPay-=$sPay; 
                                    }
                                    $where=array('sID'=>$s['sID']);
                                    $update=$this->db->update($this->general->table(30),$data,$where);
                                    if($update==false){$error=__LINE__;SetMessage(66);}
                                }
                                if(isset($br)){break;}
                            }
                        }
                    }
                }
                elseif($l['caID']==CHART_OF_ACCOUNT_PAYABLE&&$d['leAmountDr']!=0){
                    $sup=$this->supplierInfoBylCode($l['lCode']);
                    $currentPay=$d['leAmountDr'];
                    if(!empty($sup)){
                        $allPurchases=$this->db->selectAll($this->general->table(15),'where purPay>0 and supID='.$sup['supID'].' order by purID desc','purID,purPay');
                        if(!empty($allPurchases)){
                            foreach($allPurchases as $pur){
                                $cPayable=$pur['purPay'];
                                if($cPayable>0){
                                    if($cPayable>=$currentPay){
                                        $data=array('purPay'=>($cPayable-$currentPay));
                                        $br=1;
                                    }
                                    else{
                                        $data=array('purPay'=>0);
                                        $currentPay-=$cPayable; 
                                    }
                                    $where=array('purID'=>$pur['purID']);
                                    $update=$this->db->update($this->general->table(15),$data,$where);
                                    if($update==false){$error=__LINE__;SetMessage(66);}
                                }
                                if(isset($br)){break;}
                            }
                        }
                    }
                }
            }
            if(!isset($error)){
                $v['actionType']=$actionType;
                $v['actionTime']=TIME;
                $dVeID=$this->db->insert($this->general->table(150),$v,'getId');
                if($dVeID==true){
                    foreach($ledgers as $data){
                        $data['dVeID']=$dVeID;
                        $insert=$this->db->insert($this->general->table(151),$data);
                        if($insert==false){$error=__LINE__;SetMessage(66);}
                    }
                }else{$error=__LINE__;SetMessage(66);}
                if(!isset($error)){
                    $where=array('veID'=>$veID);
                    $delete=$this->db->delete($this->general->table(59),$where);
                    if($delete==false){$error=__LINE__;SetMessage(66);}
                }
            }
            if(isset($trStart)){
                if(!isset($error)){
                    $ac='COMMIT';
                    if($newTransection=='Yes'){SetMessage(148);}
                }else{$ac='ROLLBACK';}
                //mysqli_query($GLOBALS['connection'], $ac);
                
                mysqli_query($GLOBALS['connection'],$ac);
            }
            if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : db-'.$error));}}
            if(isset($error)){return false;}else{return true;}
        }
        
        public function productStockLogRemove($pls,$minusSaleStatus){
            $currentStock=$this->productStockByID($pls['pID'],$pls['bID']);
            $newStock=$currentStock-$pls['changeStock'];
            if($newStock<0){
                if(!in_array($pls['bID'],$minusSaleStatus)){
                    $p=$this->productInfoByID($pls['pID']);
                    SetMessage(70,$p['pName'],$currentStock,$pls['changeStock']);
                    $error='erp'.__LINE__;
                }
            }
            if(!isset($error)){
                $data=array('currentQuantity'=>$newStock);
                $where=array('pID'=>$pls['pID'],'bID'=>$pls['bID']);
                $update=$this->db->update($this->general->table(13),$data,$where);
                if($update==true){
                    $where=array('pslID'=>$pls['pslID']);
                    $delete=$this->db->delete($this->general->table(33),$where);
                    if($delete==false){$error='erp-'.__LINE__;SetMessage(66);}
                }else{$error='erp-'.__LINE__;SetMessage(66);}
            }
            if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
            if(!isset($error)){return true;}else{return false;}
        }
        public function reportDownloadButton(){
        ?>
        <button type="button" style="background:none;border:none;" onclick="jsonToPDF()"><img src="images/pdf_icon.png" alt=""/></button>

        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

        <button type="button" style="background:none;border:none;" onclick="jsonExportXls()"><img src="images/excel_icon.png" alt=""/></button>
        <?php
        }

        public function currentDueByLID($lID){
            $due=0;
            $query="SELECT (SUM(le.leAmountDr)- SUM(le.leAmountCr)) AS balance
            FROM acc_ledger l
            LEFT JOIN acc_ledger_entry le ON(le.lID=l.lID)
            WHERE l.lID=".$lID;
            $cBalance=$this->db->fetchQuery($query);
            if(!empty($cBalance[0])){$due+=floatval($cBalance[0]['balance']);}
            $query="SELECT SUM(caAmount) AS balance FROM acc_cheque_n_advance WHERE STATUS=0 AND caFor=".ACCOUNT_CH_N_ADVANCE_FOR_DUE." AND lID=".$lID;
            $cBalance=$this->db->fetchQuery($query);
            if(!empty($cBalance)){$due-=floatval($cBalance[0]['balance']);}   
            return $due;
        }
    }
?>