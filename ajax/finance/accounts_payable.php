<?php
    $pbStatus=$db->modulePermission(92,'bID');
    $bID            = intval($_GET['acc_branch']);
    $q=array();
    if($bID!=0){
        if(in_array($bID,$pbStatus)){$q[]='l.bID='.$bID;}
        else{$error=__LINE__;SetMessage(63,'Branch');}
    }
    if(!isset($error)){
        if($_GET['accounts_payable']=='sup_pur_am'){
            $supID=intval($_GET['filter_sub']);
            $sup=$erp->supplierInfoByID($supID);
            if(empty($sup)){$error=__LINE__;SetMessage(63,'Supplier');}
            elseif(!in_array($sup['bID'],$pbStatus)){$error=__LINE__;SetMessage(63,'Supplier');}
            else{$q[]="l.lCode='".$sup['lCode']."'";}
        }
    }
    if(!isset($error)){
        $q[]='l.bID in ('.implode(',',$pbStatus).')';
        $q[]='l.caID=2';//caID 2 = account payable
        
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
        else{$searchOrder=' order by l.lTitle asc';}
        
        
        $sq="where ".implode(' and ',$q);
        $query="SELECT 
        l.lID,l.lCode,l.lTitle,l.createdOn,
        b.bName,b.bOrder,
        SUM(le.leAmountDr) AS leAmountDr, SUM(le.leAmountCr) AS leAmountCr,
        (SUM(le.leAmountDr)-SUM(le.leAmountCr)) as balance,
        (select max(pur.orderDate) from ".$general->table(15)." pur where pur.supID=sup.supID) as lastInvoice,
        max(ve.veTime) lastPay
        FROM ".$general->table(64)." l
        LEFT JOIN ".$general->table(39)." b ON(b.bID=l.bID)
        LEFT JOIN ".$general->table(60)." le ON(le.lID=l.lID)
        LEFT JOIN ".$general->table(59)." ve on(ve.veID=le.veID and ve.vcID!=5)
        left join ".$general->table(6)." sup on(sup.lCode=l.lCode)
        ".$sq."
        GROUP BY l.lID";if(isset($_GET['ziro'])){$ziro=1;}else{$ziro=0;}
        if($ziro==1){
            $query.=' having balance!=0';
        }
        $query.=$searchOrder;
        $ledgers=$db->fetchQuery($query);
        //        $ledgers=$db->selectAll($general->table(124),$query,'','d');
        if(!empty($ledgers)){
            $ledger=array();foreach($ledgers as $l){$ledger[$l['lID']]=$l['lID'];}
            $cheques=$db->selectAll($general->table(71),'where status=0 and caFor='.ACCOUNT_CH_N_ADVANCE_FOR_DUE.' and lID in('.implode(',',$ledger).') group by lID','sum(caAmount) as caAmount,lID');
            $general->arrayIndexChange($cheques,'lID');
            $advance=$db->selectAll($general->table(71),'where status=0 and caFor='.ACCOUNT_CH_N_ADVANCE_FOR_ADVANCE.' and lID in('.implode(',',$ledger).') group by lID','sum(caAmount) as caAmount,lID');
            $general->arrayIndexChange($advance,'lID');
            if(1==2){ ?><script type="text/javascript"> var d= <?php }
            ?>
            {
                "status": 1,
                "message": "",
                "fixedHeader": "",
                "htmlSetId":"accounts_payable",
                "upMainJson": "Yes",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"accounts_payable",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "pdfName":"Accounts Payable",
                "tmeta":[
                    {"title":"Accounts Payable"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"}
                            <?php
                                if($_GET['accounts_payable']=='sup_pur_am'){
                                ?>
                                ,{"t":"Supplier","v":"<?=$sup['supCompanyName']?>"}
                                <?php
                                }
                            ?>
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Branch","pw":"15","sby":"sb_br"}],
                    "c":[{"t":"Ledger ID","pw":"20","sby":"sb_lc"}],
                    "d":[{"t":"Ledger","pw":"auto","sby":"sb_lg"}],
                    "e":[{"t":"Opening Date","pw":"24","sby":"sb_od"}],
                    "f":[{"t":"Debit","pw":"25","class":"amount_td"}],
                    "g":[{"t":"Credit","pw":"25","class":"amount_td"}],
                    "h":[{"t":"Balance","pw":"25","class":"amount_td"}],
                    "i":[{"t":"Cash/Cheque","pw":"20","class":"amount_td"}],
                    "j":[{"t":"Due AMT","pw":"25","class":"amount_td"}],
                    "k":[{"t":"Advance","pw":"20","class":"amount_td"}],
                    "l":[{"t":"L.Invoice","pw":"20","sby":"sb_li"}],
                    "m":[{"t":"L.Payment","pw":"20",  "sby":"sb_lp"}]
                }],
                "tbody":[
                    <?php
                        $tDr=0;
                        $tCr=0;
                        $tBl=0;
                        $tCh=0;
                        $tDu=0;
                        $tAd=0;
                        $count=count($ledgers);
                        $i=1;
                        foreach($ledgers as $l){
                            if(array_key_exists($l['lID'],$cheques)){
                                $ch=$cheques[$l['lID']]['caAmount'];
                                $da=$l['balance']-$ch;
                            }
                            else{
                                $ch=0;
                                $da=$l['balance'];
                            }
                            if(array_key_exists($l['lID'],$advance)){$ad=$advance[$l['lID']]['caAmount'];}
                            else{$ad=0;}

                            $tDr+=$l['leAmountDr'];
                            $tCr+=$l['leAmountCr'];
                            $tBl+=$l['balance'];
                            $tCh+=$ch;
                            $tDu+=$da;
                            $tAd+=$ad;
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$l['bName']?>"}],
                            "c":[{"t":"<?=$l['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                            "d":[{"t":"<?=$l['lTitle']?>"}],
                            "e":[{"t":"<?=$general->make_date($l['createdOn'])?>"}],
                            "f":[{"t":"<?=number_format($l['leAmountDr'],2)?>"}],
                            "g":[{"t":"<?=number_format($l['leAmountCr'],2)?>"}],
                            "h":[{"t":"<?=number_format($l['balance'],2)?>"}],
                            "i":[{"t":"<?=number_format($ch,2)?>"}],
                            "j":[{"t":"<?=number_format($da,2)?>"}],
                            "k":[{"t":"<?=number_format($ad,2)?>"}],
                            "l":[{"t":"<?=$general->make_date($l['lastInvoice'])?>"}],
                            "m":[{"t":"<?=$general->make_date($l['lastPay'])?>"}]
                        }
                        <?php
                            if($i<$count){echo ',';}
                            $i++;
                        }
                        $tBal=$tDr-$tCr;
                        $tDebit=number_format($tDr,2);
                        $tCredit=number_format($tCr,2);
                        $tBal=number_format($tBal,2);
                    ?>
                ],
                "tfoot":[{
                    "a":[{"t":""}],
                    "b":[{"t":""}],
                    "c":[{"t":"TOTAL"}],
                    "d":[{"t":""}],
                    "e":[{"t":""}],
                    "f":[{"t":"<?=$tDebit?>"}],
                    "g":[{"t":"<?=$tCredit?>"}],
                    "h":[{"t":"<?=$tBal?>"}],
                    "i":[{"t":"<?=number_format($tCh,2)?>"}],
                    "j":[{"t":"<?=number_format($tDu,2)?>"}],
                    "k":[{"t":"<?=number_format($tAd,2)?>"}],
                    "l":[{"t":""}],
                    "m":[{"t":""}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status": 1,
                        "tableClass":"purchase_bottom_right_table balance_check",
                        "htmlSetId":"f_total",
                        "tbody":[
                            {"a":[{"t":"Debit","tb":"yes"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tDebit?>","tb":"yes"}]},
                            {"a":[{"t":"Credit","tb":"yes"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tCredit?>","tb":"yes"}]},
                            {"a":[{"t":"Balance","tb":"yes"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tBal?>","tb":"yes"}]}
                        ]
                    }
                }]
            }
            <?php
            if(1==2){ ?></script><?php }
        }else{
        ?>
        {
        "status": "0",
        "htmlSetId":"accounts_payable",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }else{
        $eMsg=show_msg('Yes');
    ?>
    {
    "status": 0,
    "htmlSetId":"accounts_payable",
    "message": [<?=implode(',',$eMsg)?>]
    }
    <?php

    }
?>
