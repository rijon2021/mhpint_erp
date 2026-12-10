<?php
    $pbStatus       = $db->modulePermission(42,'bID');
    $bID            = intval($_GET['acc_branch']);
    $start          = strtotime($_GET['st']);
    $en             = strtotime($_GET['et']);
    $caID           = intval($_GET['ch_acc']);
    $skip_ziro      = intval($_GET['skip_ziro']);
    if(empty($start))$start=TODAY_TIME;
    if(empty($en))$en=TOMORROW_TIME;
    if($_GET['l_code']!=''){
        $lCode=$_GET['l_code'];
        $l=$erp->accLedgerInfoBycode($lCode);
        if(empty($l)){$error=__LINE__;SetMessage(63,'Ledger');}
        else{$lID=$l['lID'];}
    }
    elseif($_GET['acc_ladger_id']){
        $lID        = intval($_GET['acc_ladger_id']);
    }
    else{
        $lID        = intval($_GET['acc_ladger']);
    }
    $date_between   = intval($_GET['date_between']);
    $q='';
    if($date_between==1){
        $q.= ' and veTime between '.$start.' and '.$en;
    }
    //$b=$erp->branchInfoByID($bID);if(empty($b)){echo 'Invalid branch.<br>';$error=__LINE__;}
    $ca=$db->get_rowData($general->table(62),'caID',$caID);if(empty($ca)){echo 'Invalid Chart of accounts.<br>';$error=__LINE__;}
    if(!isset($error)){
        $cusCA=$erp->accSettingsValueByKey('new_cus_ca');
        $supCA=$erp->accSettingsValueByKey('new_sup_ca');
        if($lID!=0){
            $l=$db->get_rowData($general->table(64),'lID',$lID);
            if(empty($l)){echo 'Invalid ledger';$error=__LINE__;}
            elseif(!in_array($l['bID'],$pbStatus)){echo 'Invalid ledger';$error=__LINE__;}
            else{
                $sby = $_GET['sby'];
                $ord = $_GET['ord'];
                if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
                if($sby=='sb_dt'){$searchOrder = ' order by veTime '.$orderBy;}
                elseif($sby=='sb_vc'){$searchOrder = ' order by veCode '.$orderBy;}
                elseif($sby=='sb_vn'){$searchOrder = ' order by vcTitle '.$orderBy;}
                elseif($sby=='sb_pm'){$searchOrder = ' order by pmTitle '.$orderBy;}
                elseif($sby=='sb_db'){$searchOrder = ' order by leAmountDr '.$orderBy;}
                elseif($sby=='sb_cr'){$searchOrder = ' order by leAmountCr '.$orderBy;}
                elseif($sby=='sb_bl'){$searchOrder = ' order by balance '.$orderBy;}
                elseif($sby=='sb_pb'){$searchOrder = ' order by uFullName '.$orderBy;}  
                else{$searchOrder=' order by veTime asc';}
                $q.= $searchOrder;
                $ledgers=$db->selectAll($general->table(125),'where lID='.$lID.$q);
            }
            if(!empty($ledgers)){
                $general->arrayTabRemove($ledgers);
                if($date_between==1){
                    $bf=$db->fetchQuery("select (sum(leAmountDr)-sum(leAmountCr)) as bl from ".$general->table(125).' where lID='.$lID." and veTime <".$start);
                    $bf=$bf[0]['bl'];
                }else{$bf=0;}
                $dateRange=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en);
                $jsArray=array(
                    'status'=>1,
                    'message'=>'',
                    'fixedHeader'=>'',
                    'divClass'=>'report_table',
                    'upMainJson'=>'Yes',
                    'htmlSetId'=>'finance_ledger_statment',
                    'tableClass'=>'only_show table_fixed_header',
                    'sortingFunction'=>'finance_ledger_statment',
                    'cSby'=>$sby,
                    'cOrd'=>$ord,
                    'pdfName'=>'Ledger Statement '.$l['lTitle']
                );
                $jsArray['tmeta'][0]=array('title'=>'Ledger Statment');
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Chart of accounts','v'=>$ca['caTitle']);
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Ledger','v'=>$l['lTitle']);
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Date Range','v'=>$dateRange);
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):'All');

                $col=1;
                $jsArray['thead'][0][$col++][]=array('t'=>'SL'         ,'pw'=>6);
                $jsArray['thead'][0][$col++][]=array('t'=>'Date'       ,'pw'=>20   ,'class'=>'nowrap'      ,'sby'=>'sb_dt');
                $jsArray['thead'][0][$col++][]=array('t'=>'Voucher ID' ,'pw'=>20   ,'class'=>'nowrap'      ,'sby'=>'sb_vc');
                $jsArray['thead'][0][$col++][]=array('t'=>'Ref ID'     ,'pw'=>30   ,'class'=>'nowrap');
                $jsArray['thead'][0][$col++][]=array('t'=>'Voucher'    ,'pw'=>30                           ,'sby'=>'sb_vn');
                $jsArray['thead'][0][$col++][]=array('t'=>'Modes'      ,'pw'=>20                           ,'sby'=>'sb_pm');
                $jsArray['thead'][0][$col++][]=array('t'=>'Particulars','pw'=>'auto');
                $jsArray['thead'][0][$col++][]=array('t'=>'Debit'      ,'pw'=>20   ,'class'=>'amount_td'   ,'sby'=>'sb_db');
                $jsArray['thead'][0][$col++][]=array('t'=>'Credit'     ,'pw'=>20   ,'class'=>'amount_td'   ,'sby'=>'sb_cr');
                $jsArray['thead'][0][$col++][]=array('t'=>'Balance'    ,'pw'=>20   ,'class'=>'amount_td');
                $jsArray['thead'][0][$col++][]=array('t'=>'Posted by'  ,'pw'=>25   ,'class'=>'nowrap'      ,'sby'=>'sb_pb');
                /*
                if(1==2){ ?><script type="text/javascript"> var d=<?php }

                ?>  
                {
                "status": 1,
                "message": "",
                "fixedHeader": "",
                "divClass":"report_table",
                "upMainJson": "Yes",
                "htmlSetId":"finance_ledger_statment",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction": "finance_ledger_statment",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "pdfName":"Ledger Statement <?=$l['lTitle']?>",
                "tmeta":[
                {"title":"Ledger Statment"},
                {
                "info":
                [
                {"t":"Chart of accounts","v":"<?=$l['lTitle']?>"},
                {"t":"Ledger","v":"<?=$l['lTitle']?>"},
                {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                ]
                }
                ],
                "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Date","sby":"sb_dt","pw":"20","class":"nowrap"}],
                "c":[{"t":"Voucher ID","sby":"sb_vc","pw":"20","class":"nowrap"}],
                "d":[{"t":"Ref ID","pw":"30","class":"nowrap"}],
                "e":[{"t":"Voucher","sby":"sb_vn","pw":"30"}],
                "f":[{"t":"Modes","sby":"sb_pm","pw":"20"}],
                "g":[{"t":"Particulars","pw":"auto"}],
                "h":[{"t":"Debit","sby":"sb_db","pw":"20","class":"amount_td"}],
                "i":[{"t":"Credit","sby":"sb_cr","pw":"20","class":"amount_td"}],
                "j":[{"t":"Balance","pw":"20","class":"amount_td"}],
                "k":[{"t":"Posted by","sby":"sb_pb","pw":"25","class":"nowrap"}]
                }],
                "tbody":[
                <?php
                */
                $tDebit=0;
                $tCredit=0;
                $tBal=0;
                $count=count($ledgers);
                $i=1;
                $j=0;
                $general->arrayTabRemove($ledgers);
                $general->arrayContentShow($ledgers);
                foreach($ledgers as $le){
                    $voucher=str_ireplace('Voucher','',str_ireplace('Journal','',$le['vcTitle']));
                    $tBal+=$le['leAmountDr'];
                    $tBal-=$le['leAmountCr'];
                    $tDebit+=$le['leAmountDr'];
                    $tCredit+=$le['leAmountCr'];
                    $col=1;
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['veTime'],'d'));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$le['veCode'],'hrf'=>MODULE_VOUCHER_LIST.'&v_code='.$le['veCode'],'trg'=>'b');
                    if($voucher=='Sales '){
                        $jsArray['tbody'][$j][$col++][]=array('t'=>$le['refID'],'hrf'=>MODULE_SALSE_DETAILS.'&inv_code='.$le['refID'],'trg'=>'b');
                    }
                    else{
                        $jsArray['tbody'][$j][$col++][]=array('t'=>$le['refID']);
                    }
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$voucher);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$le['pmTitle']);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$general->content_show($le['leParticulars']));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountDr'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountCr'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($tBal,2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$le['uFullName']);
                    /*     ?>
                    {
                    "a":[{"t":"<?=$i?>"}],
                    "b":[{"t":"<?=$general->make_date($le['veTime'],'d')?>"}],
                    "c":[{"t":"<?=$le['veCode']?>","hrf":"<?=MODULE_VOUCHER_LIST.'&v_code='.$le['veCode']?>","trg":"b"}],
                    "d":[{"t":"<?=$le['refID']?>"}],
                    "e":[{"t":"<?=str_ireplace('Voucher','',str_ireplace('Journal','',$le['vcTitle']))?>"}],
                    "f":[{"t":"<?=$le['pmTitle']?>"}],
                    "g":[{"t":"<?=$general->content_show($le['leParticulars'])?>"}],
                    "h":[{"t":"<?=number_format($le['leAmountDr'],2)?>"}],
                    "i":[{"t":"<?=number_format($le['leAmountCr'],2)?>"}],
                    "j":[{"t":"<?=number_format($tBal,2)?>"}],
                    "k":[{"t":"<?=$le['uFullName']?>"}]
                    }
                    <?php
                    if($i<$count){echo ',';}
                    */
                    $j++;
                    $i++;
                }
                $tDebit=number_format($tDebit,2);
                $tCredit=number_format($tCredit,2);
                $col=1;
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tDebit);
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tCredit);
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tBal,2));
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');

                $jsArray['total'][0]['type']='table';
                $jsArray['total'][0]['table']=array(
                    'status'=>1,
                    'divClass'=>'float-right',
                    'tableClass'=>'purchase_bottom_right_table balance_check',
                    'htmlSetId'=>'f_total',
                );
                $i=0;
                $col=1;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'B.F');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($bf,2),'class'=>'amount_td');
                $i++;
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
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tBal,2),'class'=>'amount_td');
                $i++;
                $col=0;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Closing');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($bf+$tBal,2),'class'=>'amount_td');

                $jsArray['total2'][0]['type']='table';
                $jsArray['total2'][0]['table']=array(
                    'status'=>1,
                    'tableClass'=>'',
                    'htmlSetId'=>'ledger_name',
                );
                $i=0;
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br><b>Ledger</b>');
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br>&nbsp;&#58&nbsp;');
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br><b>'.$l['lTitle'].'</b>');
                /*
                ?>
                ],
                "tfoot":[{
                "a":[{"t":""}],
                "b":[{"t":""}],
                "c":[{"t":"TOTAL"}],
                "d":[{"t":""}],
                "e":[{"t":""}],
                "f":[{"t":""}],
                "g":[{"t":""}],
                "h":[{"t":"<?=$tDebit?>"}],
                "i":[{"t":"<?=$tCredit?>"}],
                "j":[{"t":"<?=number_format($tBal,2)?>"}],
                "k":[{"t":""}]
                }],
                "total":[{
                "type":"table",
                "table":{
                "status": 1,
                "divClass":"float-right",
                "tableClass":"purchase_bottom_right_table balance_check",
                "htmlSetId":"f_total",
                "tbody":[
                {"a":[{"t":"B.F"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>","class":"amount_td"}]},
                {"a":[{"t":"Debit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=$tDebit?>","class":"amount_td"}]},
                {"a":[{"t":"Credit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=$tCredit?>","class":"amount_td"}]},
                {"a":[{"t":"Balance"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($tBal,2)?>","class":"amount_td"}]},
                {"a":[{"t":"Closing"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf+$tBal,2)?>","class":"amount_td"}]}
                ]
                }
                }],
                "total2":[{
                "type":"table",
                "table":{
                "status": 1,
                "tableClass":"",
                "htmlSetId":"ledger_name",
                "tbody":[
                {"a":[{"t":"<br><b>Ledger</b>"}],"b":[{"t":"<br>&nbsp; &#58 &nbsp;"}],"c":[{"t":"<br><b><?=$l['lTitle']?></b>"}]}
                ]
                }
                }]
                }
                <?php 
                */
                //                print_r($jsArray);
                $j++;
                echo json_encode($jsArray);
                /*  if(1==2){ ?></script><?php }*/
            }
            else{
                if($date_between==1){
                    $bf=$db->fetchQuery("select (sum(leAmountDr)-sum(leAmountCr)) as bl from ".$general->table(125).' where lID='.$lID." and veTime <".$start);
                    $bf=$bf[0]['bl'];
                }else{$bf=0;}

                if(1==2){ ?><script type="text/javascript"> var d=<?php } ?>
                {
                    "status": 1,
                    "message": "",
                    "fixedHeader": "",
                    "divClass":"report_table",
                    "upMainJson": "Yes",
                    "htmlSetId":"finance_ledger_statment",
                    "total":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "divClass":"float-right",
                            "tableClass":"purchase_bottom_right_table balance_check",
                            "htmlSetId":"f_total",
                            "tbody":[
                                {"a":[{"t":"B.F"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>","class":"amount_td"}]},
                                {"a":[{"t":"Debit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Credit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Balance"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Closing"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>","class":"amount_td"}]}
                            ]
                        }
                    }],
                    "total2":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "tableClass":"",
                            "htmlSetId":"ledger_name",
                            "tbody":[
                                {"a":[{"t":"<br><b>Ledger</b>"}],"b":[{"t":"<br>&nbsp; &#58 &nbsp;"}],"c":[{"t":"<br><b><?=$l['lTitle']?></b>"}]}
                            ]
                        }
                    }]
                }
            <?php if(1==2){ ?></script><?php }

            }
        }
        else{
            $q=array();
            $q[]='ls.bID in('.implode(',',$pbStatus).')';
            if($date_between==1){
                $q[]= 'ls.veTime between '.$start.' and '.$en;
            }
            if($bID!=''){$q[]='ls.bID='.$bID;}

            $sby = $_GET['sby'];
            $ord = $_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='desc';}else{$orderBy='asc';}}else{$orderBy='asc';}
            if($sby=='sb_br'){$searchOrder = ' order by b.bOrder '.$orderBy;}
            elseif($sby=='sb_lc'){$searchOrder = ' order by ls.lCode '.$orderBy;}
            elseif($sby=='sb_lt'){$searchOrder = ' order by lastTransaction '.$orderBy;}
            elseif($sby=='sb_od'){$searchOrder = ' order by ls.createdOn '.$orderBy;}
            elseif($sby=='sb_li'){$searchOrder = ' order by lInv '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by ccInvPrf '.$orderBy;}
            elseif($sby=='sb_db'){$searchOrder = ' order by sum(ls.leAmountDr)  '.$orderBy;}
            elseif($sby=='sb_cr'){$searchOrder = ' order by sum(ls.leAmountCr) '.$orderBy;}
            elseif($sby=='sb_bl'){$searchOrder = ' order by balance '.$orderBy;}
            else{$searchOrder=' order by b.bOrder '.$orderBy;}                                                  

            /* $sOrder=array(
            'sb_br'=>'b.bOrder',
            'sb_lc'=>'ls.lCode',
            'sb_lt'=>'lastTransaction',
            'sb_od'=>'ls.createdOn',
            'sb_li'=>'lInv',
            'sb_db'=>'sum(ls.leAmountDr)',
            'sb_cr'=>'sum(ls.leAmountCr)',
            'sb_bl'=>'balance',
            'sb_ct'=>'cc.ccInvPrf',
            ); 
            $searchOrder=$general->searchOrder($sby,$ord,$searchOrder);  
            if(empty($searchOrder)){ $searchOrder=' order by b.bOrder asc ' ;  }  */  
            $q[]='ls.caID='.$caID;
            $having='';
            if($skip_ziro==1){$having='having (sum(ls.leAmountDr)-sum(ls.leAmountCr))!=0';}
            $sq=' where '.implode(' and ',$q);
            if($caID==$supCA){
                $query="SELECT
                b.bName,b.bOrder,ls.lCode,ls.lTitle,ls.createdOn,
                max(ls.veTime) AS lastTransaction,
                sum(ls.leAmountDr) as leAmountDr,sum(ls.leAmountCr) as leAmountCr,
                (sum(ls.leAmountDr)-sum(ls.leAmountCr)) as balance,
                (select max(pur.orderDate) from purchase pur where sup.supID=pur.supID) as lInv
                FROM ".$general->table(125)." ls 
                left join ".$general->table(39)." b on(b.bID=ls.bID)
                left join ".$general->table(6)." sup on(sup.lCode=ls.lCode)
                ".$sq."
                group by ls.lCode
                ".$having." ".$searchOrder;
            }
            elseif($caID==$cusCA){
                $query="SELECT
                b.bName,ls.lCode,ls.lTitle,ls.createdOn,cc.ccInvPrf,
                max(ls.veTime) AS lastTransaction,
                sum(ls.leAmountDr) as leAmountDr,sum(ls.leAmountCr) as leAmountCr,
                (sum(ls.leAmountDr)-sum(ls.leAmountCr)) as balance,
                (select max(cs.billingDate) from ".$general->table(30)." cs where cs.cID=c.cID) as lInv
                FROM ".$general->table(125)." ls 
                left join ".$general->table(39)." b on(b.bID=ls.bID)
                left join ".$general->table(22)." c on(c.lCode=ls.lCode)
                left join ".$general->table(40)." cc on(cc.ccID=c.ccID)
                ".$sq."
                group by ls.lCode
                ".$having." ".$searchOrder;
            }
            else{
                $query="
                SELECT 
                b.bName,
                ls.lCode,ls.lTitle,ls.createdOn,
                max(ls.veTime) AS lastTransaction,
                sum(ls.leAmountDr) as leAmountDr,sum(ls.leAmountCr) as leAmountCr,(sum(ls.leAmountDr)-sum(ls.leAmountCr)) as balance FROM ".
                $general->table(125)." ls 
                left join ".$general->table(39)." b on(b.bID=ls.bID)
                ".$sq." group by ls.lCode ".$having." ".$searchOrder;
            }
            $ledgers=$db->fetchQuery($query);
            $q=array();
            if($bID!=''){$q[]='bID='.$bID;}
            $q[]='bID in('.implode(',',$pbStatus).')';
            $q[]='caID='.$caID;
            $query=' where '.implode(' and ',$q);
            if($date_between==1){
                $q[]='veTime<'.$start;
                $query=' where '.implode(' and ',$q);
                $bf=$db->fetchQuery("select (sum(leAmountDr)-sum(leAmountCr)) as bl from ".$general->table(125).$query);
                $bf=$bf[0]['bl'];
            }
            else{
                $bf=0;
            }
            if(!empty($ledgers)){
                $general->arrayTabRemove($ledgers);
                 $dateRange=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en);
                $jsArray=array(
                    'status'=>1,
                    'message'=>'',
                    'fixedHeader'=>'',
                    'divClass'=>'report_table',
                    'upMainJson'=>'Yes',
                    'htmlSetId'=>'finance_ledger_statment',
                    'tableClass'=>'only_show table_fixed_header',
                    'sortingFunction'=>'finance_ledger_statment',
                    'cSby'=>$sby,
                    'cOrd'=>$ord,
                    'pdfName'=>'Ledger Statement '
                );
                $jsArray['tmeta'][0]=array('title'=>'Ledger Statment');
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Chart of accounts','v'=>$ca['caTitle']);
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Date Range','v'=>$dateRange);
                $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):'All');

                $col=1;
                $jsArray['thead'][0][$col++][]=array('t'=>'SL'  ,'pw'=>6);
                $jsArray['thead'][0][$col++][]=array('t'=>'Branch'  ,'pw'=>20  ,'sby'=>'sb_dt');
                $jsArray['thead'][0][$col++][]=array('t'=>'Ledger ID' ,'pw'=>20   ,'class'=>'nowrap'      ,'sby'=>'sb_lc');
                if($caID==$cusCA){
                    $jsArray['thead'][0][$col++][]=array('t'=>'Cat'     ,'pw'=>6 ,  'sby'=>'sb_ct','class'=>'nowrap');
                }
                $jsArray['thead'][0][$col++][]=array('t'=>'Ledger'    ,'pw'=>'auto'                          ,'sby'=>'sb_lt');
                $jsArray['thead'][0][$col++][]=array('t'=>'Opening Date'      ,'pw'=>20        ,'sby'=>'sb_od');
                if($caID==$cusCA||$caID==$supCA){
                    $jsArray['thead'][0][$col++][]=array('t'=>'L.Invoice','pw'=>'20'  , 'sby'=>'sb_li');
                }
                $jsArray['thead'][0][$col++][]=array('t'=>'Last Tr. Date'      ,'pw'=>20  ,'sby'=>'sb_lt');
                $jsArray['thead'][0][$col++][]=array('t'=>'Debit'     ,'pw'=>25   ,'class'=>'amount_td'   ,'sby'=>'sb_db');
                $jsArray['thead'][0][$col++][]=array('t'=>'Credit'     ,'pw'=>25   ,'class'=>'amount_td'   ,'sby'=>'sb_cr');
                $jsArray['thead'][0][$col++][]=array('t'=>'Balance'    ,'pw'=>25   ,'class'=>'amount_td');

                $tDebit=0;
                $tCredit=0;
                $count=count($ledgers);
                $i=1;
                $j=1;
                foreach($ledgers as $le){
                    $tDebit+=$le['leAmountDr'];
                    $tCredit+=$le['leAmountCr'];
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$le['bName']);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$le['lCode'],'hrf'=>MODULE_LEDGER_STATMENT.'&l_code='.$le['lCode'].'&st='.$_GET['st'].'&et='.$_GET['et'],'trg'=>'b');
                    if($caID==$cusCA){
                        $jsArray['tbody'][$j][$col++][]=array('t'=>$le['ccInvPrf']);
                    }
                    $jsArray['tbody'][$j][$col++][]=array('t'=>preg_replace('/\s+/', ' ',$le['lTitle']),'hrf'=>MODULE_LEDGER_STATMENT.'&l_code='.$le['lCode'].'&st='.$_GET['st'].'&et='.$_GET['et'].'&dtbd='.$date_between);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['createdOn']));
                    if($caID==$cusCA||$caID==$supCA){
                        $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['lInv']));
                    }
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($le['lastTransaction']));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountDr'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['leAmountCr'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($le['balance'],2));
                    $j++;
                    $i++;
                }
                $tBal=$tDebit-$tCredit;
                $tDebit=number_format($tDebit,2);
                $tCredit=number_format($tCredit,2);
                $col=1;

                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
                if($caID==$cusCA){$jsArray['tfoot'][0][$col++][]=array('t'=>'');}
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                if($caID==$cusCA||$caID==$supCA){$jsArray['tfoot'][0][$col++][]=array('t'=>'');}
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tDebit);
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tCredit);
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tBal,2));
                
                $jsArray['total'][0]['type']='table';
                $jsArray['total'][0]['table']=array(
                    'status'=>1,
                    'divClass'=>'float-right',
                    'tableClass'=>'purchase_bottom_right_table balance_check',
                    'htmlSetId'=>'f_total',
                );
                $i=0;
                $col=1;
                 $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'B.F');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($bf,2),'class'=>'amount_td');
                $i++;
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
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tBal,2),'class'=>'amount_td');
                $i++;
                $col=0;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Closing');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($bf+$tBal,2),'class'=>'amount_td');
                
                $jsArray['total2'][0]['type']='table';
                $jsArray['total2'][0]['table']=array(
                    'status'=>1,
                    'tableClass'=>'',
                    'htmlSetId'=>'ledger_name',
                );
                $i=0;
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br><b>Chart of Accounts</b>');
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br>&nbsp;&#58&nbsp;');
                $jsArray['total2'][0]['table']['tbody'][$i][$col++][]=array('t'=>'<br><b>'.$ca['caTitle'].'</b>');
               
                $j++;
                echo json_encode($jsArray);
                

              /*  if(1==2){ ?><script type="text/javascript">var d=<?php }
                ?>  
                {                      
                    "status":1,
                    "message":"",
                    "fixedHeader":"",
                    "upMainJson":"Yes",
                    "htmlSetId":"finance_ledger_statment",
                    "tableClass":"only_show table_fixed_header",
                    "sortingFunction":"finance_ledger_statment",
                    "cSby":"<?=$sby?>",
                    "cOrd":"<?=$ord?>",
                    "divClass":"report_table",
                    "pdfType":"a4",
                    "pdfName":"Ledger Statement <?=$ca['caTitle']?>",
                    "tmeta":[
                        {"title":"Ledger Statement"},
                        {
                            "info":
                            [
                                {"t":"Chart of accounts","v":"<?=$ca['caTitle']?>"},
                                {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                            ]
                        }
                    ],
                    <?php
                        $col=1;
                    ?>
                    "thead":[{
                        "<?=$col++?>":[{"t":"SL","pw":"6"}],
                        "<?=$col++?>":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                        "<?=$col++?>":[{"t":"Ledger ID","sby":"sb_lc","pw":"20"}],
                        <?php if($caID==$cusCA){ ?>
                            "<?=$col++?>":[{"t":"Cat","sby":"sb_ct","pw":"6"}],
                            <?php } ?>
                        "<?=$col++?>":[{"t":"Ledger","sby":"sb_lt","pw":"auto"}],
                        "<?=$col++?>":[{"t":"Opening Date","sby":"sb_od","pw":"20"}],
                        <?php
                            if($caID==$cusCA||$caID==$supCA){
                            ?>
                            "<?=$col++?>":[{"t":"L.Invoice","sby":"sb_li","pw":"20"}],
                            <?php
                            }
                        ?>
                        "<?=$col++?>":[{"t":"Last Tr. Date","sby":"sb_lt","pw":"20"}],
                        "<?=$col++?>":[{"t":"Debit","sby":"sb_db","class":"amount_td","pw":"25"}],
                        "<?=$col++?>":[{"t":"Credit","sby":"sb_cr","class":"amount_td","pw":"25"}],
                        "<?=$col++?>":[{"t":"Balance","sby":"sb_bl","class":"amount_td","pw":"25"}]
                    }],

                    "tbody":[
                        <?php
                            $tDebit=0;
                            $tCredit=0;
                            $count=count($ledgers);
                            $i=1;
                            foreach($ledgers as $le){
                                $tDebit+=$le['leAmountDr'];
                                $tCredit+=$le['leAmountCr'];
                                $col=1;
                            ?>
                            {
                                "<?=$col++?>":[{"t":"<?=$i?>"}],
                                "<?=$col++?>":[{"t":"<?=$le['bName']?>"}],
                                "<?=$col++?>":[{"t":"<?=$le['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$le['lCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>"}],
                                <?php if($caID==$cusCA){ ?>
                                    "<?=$col++?>":[{"t":"<?=$le['ccInvPrf']?>"}],
                                    <?php } ?>
                                "<?=$col++?>":[{"t":"<?=preg_replace('/\s+/', ' ',$le['lTitle'])?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$le['lCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>"}],
                                "<?=$col++?>":[{"t":"<?=$general->make_date($le['createdOn'])?>"}],
                                <?php
                                    if($caID==$cusCA||$caID==$supCA){
                                    ?>
                                    "<?=$col++?>":[{"t":"<?=$general->make_date($le['lInv'])?>"}],
                                    <?php
                                    }
                                ?>
                                "<?=$col++?>":[{"t":"<?=$general->make_date($le['lastTransaction'])?>"}],
                                "<?=$col++?>":[{"t":"<?=number_format($le['leAmountDr'],2)?>"}],
                                "<?=$col++?>":[{"t":"<?=number_format($le['leAmountCr'],2)?>"}],
                                "<?=$col++?>":[{"t":"<?=number_format($le['balance'],2)?>"}]
                            }
                            <?php
                                if($i<$count){echo ',';}
                                $i++;
                            }
                            $tBal=$tDebit-$tCredit;
                            $tDebit=number_format($tDebit,2);
                            $tCredit=number_format($tCredit,2);
                            $col=1;
                        ?>
                    ],
                    "tfoot":[{
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":"TOTAL"}],
                        <?php if($caID==$cusCA){ ?>
                            "<?=$col++?>":[{"t":""}],
                            <?php } ?>
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":""}],
                        <?php
                            if($caID==$cusCA||$caID==$supCA){
                            ?>
                            "<?=$col++?>":[{"t":""}],
                            <?php
                            }
                        ?>
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":"<?=$tDebit?>"}],
                        "<?=$col++?>":[{"t":"<?=$tCredit?>"}],
                        "<?=$col++?>":[{"t":"<?=number_format($tBal,2)?>"}]
                    }],
                    "total":[{
                        "type":"table",
                        "table":{
                            "status":1,
                            "tableClass":"purchase_bottom_right_table balance_check",
                            "htmlSetId":"f_total",
                            "tbody":[
                                {"a":[{"t":"B.F"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>"}]},
                                {"a":[{"t":"Debit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=$tDebit?>"}]},
                                {"a":[{"t":"Credit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=$tCredit?>"}]},
                                {"a":[{"t":"Balance"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($tBal,2)?>"}]},
                                {"a":[{"t":"Closing"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf+$tBal,2)?>"}]}
                            ]
                        }
                    }],
                    "total2":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "tableClass":"",
                            "htmlSetId":"ledger_name",
                            "tbody":[
                                {"a":[{"t":"<br><b>Chart of Accounts</b>"}],"b":[{"t":"<br>&nbsp;&#58&nbsp;"}],"c":[{"t":"<br><b><?=$ca['caTitle']?></b>"}]}
                            ]
                        }
                    }]
                }
                <?php
                if(1==2){?></script><?php
                }*/
            }
            else{
                if(1==2){ ?><script type="text/javascript"> var d=<?php } ?>
                {
                    "status": 1,
                    "message": "",
                    "fixedHeader": "",
                    "divClass":"report_table",
                    "upMainJson": "Yes",
                    "htmlSetId":"finance_ledger_statment",
                    "total":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "divClass":"float-right",
                            "tableClass":"purchase_bottom_right_table balance_check",
                            "htmlSetId":"f_total",
                            "tbody":[
                                {"a":[{"t":"B.F"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>","class":"amount_td"}]},
                                {"a":[{"t":"Debit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Credit"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Balance"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"0.00","class":"amount_td"}]},
                                {"a":[{"t":"Closing"}],"b":[{"t":"&nbsp;&#58&nbsp;"}],"c":[{"t":"<?=number_format($bf,2)?>","class":"amount_td"}]}
                            ]
                        }
                    }],
                    "total2":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "tableClass":"",
                            "htmlSetId":"ledger_name",
                            "tbody":[
                                {"a":[{"t":"<br><b>Chart of accounts</b>"}],"b":[{"t":"<br>&nbsp; &#58 &nbsp;"}],"c":[{"t":"<br><b><?=$ca['caTitle']?></b>"}]}
                            ]
                        }
                    }]
                }
            <?php if(1==2){ ?></script><?php }

            }
        }
    }
    else{
        $eMsg=show_msg('Yes');
    ?>
    {
    "status": 0,
    "htmlSetId":"finance_ledger_statment",
    "message": [<?=implode(',',$eMsg)?>]
    }
    <?php   
    }
?>
