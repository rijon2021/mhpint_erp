<?php
    $pbStatus=$db->modulePermission(92,'bID');
    $bID            = intval($_GET['acc_branch']);
    $q=array();
    if($bID!=0){
        if(in_array($bID,$pbStatus)){$q[]='l.bID='.$bID;}
        else{$error=__LINE__;SetMessage(63,'Branch');}
    }
    if(!isset($error)){
        if($_GET['accounts_receivable']=='salse_by_cus'){
            $cID=intval($_GET['filter_sub']);
            $c=$erp->customerInfoByID($cID);
            if(empty($c)){$error=__LINE__;SetMessage(63,'Customer');}
            elseif(!in_array($c['bID'],$pbStatus)){$error=__LINE__;SetMessage(63,'Customer');}
            else{$q[]="l.lCode='".$c['lCode']."'";}
        }
        elseif($_GET['accounts_receivable']=='sales_persons'){
            $uID=intval($_GET['filter_sub']);
            $u=$db->get_rowData($general->table(17),'uID',$uID);
            if(empty($u)){$error=__LINE__;SetMessage(63,'Salse person');}
            else{
                $cus=$db->selectAll($general->table(22),'where cRepBy='.$uID,'cID,lCode');
                if(!empty($cus)){
                    $cu=array();foreach($cus as $c){$cu[$c['cID']]=$c['lCode'];}
                    $q[]="l.lCode in('".implode("','",$cu)."')";
                }else{$error=__LINE__;echo m(222);}
            }
        }
        elseif($_GET['accounts_receivable']=='cus_cat'){
            $ccID=intval($_GET['filter_sub']);
            $cc=$db->get_rowData($general->table(40),'ccID',$ccID);
            if(empty($cc)){$error=__LINE__;SetMessage(63,'Customer Category');}
            else{
                if($bID!=0){$sq=' and bID='.$bID;}else{$sq='';}
                $cus=$db->selectAll($general->table(22),'where ccID='.$ccID.$sq,'cID,lCode');
                if(!empty($cus)){
                    $cu=array();foreach($cus as $c){$cu[]=$c['lCode'];}
                    $q[]="l.lCode in('".implode("','",$cu)."')";
                }else{$error=__LINE__;SetMessage(152);}
            }
        }
    }
    if(!isset($error)){
        $q[]='l.bID in ('.implode(',',$pbStatus).')';
        $q[]='l.caID=1';//caID 1 = account receivable

        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by b.bOrder '.$orderBy;}
        elseif($sby=='sb_lc'){$searchOrder = ' order by l.lCode '.$orderBy;}
        elseif($sby=='sb_lg'){$searchOrder = ' order by l.lTitle '.$orderBy;}
        elseif($sby=='sb_od'){$searchOrder = ' order by l.createdOn '.$orderBy;}
        elseif($sby=='sb_db'){$searchOrder = ' order by le.leAmountDr '.$orderBy;}
        elseif($sby=='sb_cr'){$searchOrder = ' order by le.leAmountCr '.$orderBy;}
        elseif($sby=='sb_bl'){$searchOrder = ' order by balance '.$orderBy;}
        elseif($sby=='sb_li'){$searchOrder = ' order by lastInvoice '.$orderBy;}
        elseif($sby=='sb_lp'){$searchOrder = ' order by lastPay '.$orderBy;}
        elseif($sby=='sb_sp'){$searchOrder = ' order by u.uFullName '.$orderBy;}
        elseif($sby=='sb_ct'){$searchOrder = ' order by cc.ccInvPrf '.$orderBy;}
        else{$searchOrder=' order by l.lTitle asc';}

        $sq="where ".implode(' and ',$q);
/*        $query="SELECT 
        l.lID,l.lCode,l.lTitle,l.createdOn,cc.ccInvPrf,
        b.bName,
        u.uLoginName,
        SUM(le.leAmountDr) AS leAmountDr, SUM(le.leAmountCr) AS leAmountCr,
        (SUM(le.leAmountDr)-SUM(le.leAmountCr)) as balance,
        (select max(cs.billingDate) from ".$general->table(30)." cs where cs.cID=c.cID) as lastInvoice,
        max(ve.veTime) lastPay
        FROM ".$general->table(64)." l
        LEFT JOIN ".$general->table(39)." b ON(b.bID=l.bID)
        LEFT JOIN ".$general->table(60)." le ON(le.lID=l.lID)
        LEFT JOIN ".$general->table(59)." ve on(ve.veID=le.veID and ve.vcID!=5)
        left join ".$general->table(22)." c on(c.lCode=l.lCode)
        left join ".$general->table(40)." cc on(cc.ccID=c.ccID)
        left join ".$general->table(17)." u on(u.uID=c.cRepBy)
        ".$sq."
        GROUP BY l.lID";*/
        $query = "
       SELECT 
        l.lID,l.lCode,l.lTitle,l.createdOn,arh.ccInvPrf,
        arh.bName,
        arh.uLoginName,
        SUM(le.leAmountDr) AS leAmountDr, SUM(le.leAmountCr) AS leAmountCr,
        (SUM(le.leAmountDr)-SUM(le.leAmountCr)) as balance,
            arh.lastInvoice,
        arh.lastPay
        FROM ".$general->table(64)." l
        LEFT JOIN ".$general->table(60)." le ON(le.lID=l.lID)
        LEFT JOIN ".$general->table(59)." ve on(ve.veID=le.veID and ve.vcID!=5)
        left join v_acc_recivable_help arh on arh.lCode=l.lCode
        ".$sq."
        GROUP BY l.lID
        ";
        if(isset($_GET['ziro'])){$ziro=1;}else{$ziro=0;}
        if($ziro==1){
            $query.=' having balance!=0';
        }
        $query.=$searchOrder;
        $ledgers=$db->fetchQuery($query);
        if(!empty($ledgers)){
            $general->arrayContentShow($ledgers);
            $ledger=array();foreach($ledgers as $l){$ledger[$l['lID']]=$l['lID'];}
            $cheques=$db->selectAll($general->table(71),'where status=0 and caFor='.ACCOUNT_CH_N_ADVANCE_FOR_DUE.' and lID in('.implode(',',$ledger).') group by lID','sum(caAmount) as caAmount,lID');
            $general->arrayIndexChange($cheques,'lID');
            $advance=$db->selectAll($general->table(71),'where status=0 and caFor='.ACCOUNT_CH_N_ADVANCE_FOR_ADVANCE.' and lID in('.implode(',',$ledger).') group by lID','sum(caAmount) as caAmount,lID');
            $general->arrayIndexChange($advance,'lID');
            $jsArray=array(
                'status'=>1,
                'message'=>'',
                'fixedHeader'=>'',
                'divClass'=>'report_table',
                'upMainJson'=>'Yes',
                'htmlSetId'=>'accounts_receivable',
                'tableClass'=>'only_show table_fixed_header auto_with',
                'sortingFunction'=>'accounts_receivable',
                'cSby'=>$sby,
                'cOrd'=>$ord,
                'pdfName'=>'Accounts Receivable'
            );
            $jsArray['tmeta'][0]=array('title'=>'Accounts Receivable');
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):'All');
            if($_GET['accounts_receivable']=='salse_by_cus'){ 
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Customer','v'=>$c['cCompanyName']);
            }
            elseif($_GET['accounts_receivable']=='sales_persons'){
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Salse person','v'=>$u['uFullName']);
            }
            elseif($_GET['accounts_receivable']=='cus_cat'){
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Customer Category','v'=>$cc['ccTitle']);
            }

            $col=1;
            $jsArray['thead'][0][$col++][]=array('t'=>'SL'          ,'pw'=>8,'width'=>25,'class'=>'nowrap','sby'=>'sb_dt');
            $jsArray['thead'][0][$col++][]=array('t'=>'Br'          ,'pw'=>15,'class'=>'nowrap','sby'=>'sb_br');
            $jsArray['thead'][0][$col++][]=array('t'=>'Ledger ID'   ,'pw'=>25,'width'=>250,  'sby'=>'sb_lc');
            $jsArray['thead'][0][$col++][]=array('t'=>'Cat'         ,'pw'=>6,  'sby'=>'sb_ct');
            $jsArray['thead'][0][$col++][]=array('t'=>'Ledger'      ,'pw'=>'30','width'=>500,  'sby'=>'sb_lg','width'=>255);
            $jsArray['thead'][0][$col++][]=array('t'=>'Op Date'     ,'pw'=>20,  'sby'=>'sb_od','class'=>'nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Debit'       ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Credit'      ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Balance'     ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Cheque'      ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Due Amount'  ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Advance'     ,'numeric'=>1,'pw'=>20,'class'=>'amount_td nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Last Inv'    ,'pw'=>20,  'sby'=>'sb_li','class'=>'nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Last Pay'    ,'pw'=>20,  'sby'=>'sb_lp','class'=>'nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Salesperson' ,'pw'=>25,  'sby'=>'sb_sp','class'=>'nowrap');
            $tDr=$tCr=$tBal=$tCh=$tDu=$tAd=0;
            $count=count($ledgers);
            $i=1;
            $sr=1;
            $j=0;
            foreach($ledgers as $le){
                if(array_key_exists($le['lID'],$cheques)){
                    $ch=$cheques[$le['lID']]['caAmount'];
                    $da=$le['balance']-$ch;
                }
                else{
                    $ch=0;
                    $da=$le['balance'];
                }
                if(array_key_exists($le['lID'],$advance)){$ad=$advance[$le['lID']]['caAmount'];}
                else{$ad=0;}

                $tDr+=$le['leAmountDr'];
                $tCr+=$le['leAmountCr'];
                $tBal+=$le['balance'];
                $tCh+=$ch;
                $tDu+=$da;
                $tAd+=$ad;
                $col=1;
                $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$le['bName']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$le['lCode'],'hrf'=>MODULE_LEDGER_STATMENT.'&l_code='.$le['lCode'],'trg'=>'b');
                $jsArray['tbody'][$j][$col++][]=array('t'=>$le['ccInvPrf']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$le['lTitle']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($l['createdOn']));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountDr'],2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountCr'],2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['balance'],2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ch,2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($da,2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ad,2));
                $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['lastInvoice']));
                $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['lastPay']));
                $jsArray['tbody'][$j][$col++][]=array('t'=>$le['uLoginName']);
                $j++;
                $i++;
            }
            $tDebit=number_format($tDr,2);
            $tCredit=number_format($tCr,2);
            $tBal=number_format($tBal,2);
            $tCh=number_format($tCh,2);
            $tDu=number_format($tDu,2);
            $tAd=number_format($tAd,2);
            $col=1;
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tDebit);
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tCredit);
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tBal);
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tCh);
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tDu);
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tAd);
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['total'][0]['type']='table';
            $jsArray['total'][0]['table']=array(
                'status'=>1,
                'divClass'=>'float-right',
                'tableClass'=>'purchase_bottom_right_table balance_check',
                'htmlSetId'=>'f_total',
            );
            $i=0;
            $col=0;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Debit');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>$tDebit,'class'=>'amount_td');
            $i++;
            $col=0;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Credit');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>$tCredit,'class'=>'amount_td');
            $i++;
            $col=0;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Balance');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>$tBal,'class'=>'amount_td');
            echo json_encode($jsArray);
        }else{
        ?>
        {
        "status": "0",
        "htmlSetId":"accounts_receivable",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }else{
        $eMsg=show_msg('Yes');
    ?>
    {
    "status": 0,
    "htmlSetId":"accounts_receivable",
    "message": [<?=implode(',',$eMsg)?>]
    }
    <?php
    }
?>
