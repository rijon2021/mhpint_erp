<?php
    $pbStatus   = $db->modulePermission(97,'bID');
    $bID        = intval($_GET['income_statement']);
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    $s_type     = @$_GET['s_type'];
    $date_between   = intval($_GET['date_between']);
    $eaID    =$_GET['acc_exp'];
    if( $eaID !=0){ 
        $expTypes= $db->get_rowData($general->table(114),'eaID',$eaID);
        $exQuery='';
        if($date_between==1){$exQuery.=" and ve.veTime between ".$start." and ".$en;}
        if($bID!=0){$exQuery.=' and b.bID='.$bID;}
        $totalExp=0;
        $exld=$db->selectAll($general->table(115),' WHERE eaID ='.$eaID.' and bID in('.implode(',',$pbStatus).')');
        $general->arrayIndexChange($exld,'lID');
        $exls=array_keys($exld);
        $query= "SELECT (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance,b.bName,b.bOrder,b.bID,l.lID
        FROM ".$general->table(60)." le
        left join ".$general->table(59)." ve on(ve.veID=le.veID)
        left join ".$general->table(64)." l on(l.lID=le.lID)
        left join ".$general->table(39)." b on(b.bID=ve.bID)
        where l.lID in (".implode(',',$exls).")".$exQuery." group by l.bID order by b.bOrder";

        $expence    = $db->fetchQuery($query);

        if(1==2){ ?><script type="text/javascript"> var d= <?php } ?>
        {
            "status": 1,
            "message": "",
            "pdfPageType": "a4",
            "upMainJson": "Yes",
            "htmlSetId":"income_statement",
            "tableClass":"only_show fht-table",
            "pdfName":"income statement",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Income Statement"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                        {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"Branch","pw":"24"}],
                "b":[{"t":"Description","pw":"auto","width":"300"}],
                "c":[{"t":"Amount Tk","pw":"24","class":"amount_td"}]
            }],
            "tbody":[
                <?php ;
                    $total=0;
                    $count=count($expence);
                    $i=1;
                    foreach($expence as $e){
                        $total+=$e['balance'];
                    ?>
                    {
                        "a":[{"t":"<?=$e['bName']?>"}],
                        "b":[{"t":"<?=$expTypes['eaTitle']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&ea='.$e['lID']?>&ca_i=14&acc_branch=<?=$e['bID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>"}],
                        "c":[{"t":"<?=number_format($e['balance'],2)?>"}]
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    } 
                ?>
            ],
            "tfoot":[{
                "a":[{"t":""}],
                "b":[{"t":"TOTAL"}],
                "d":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]
            }]
        }
    <?php  if(1==2){ ?></script><?php }     
    }    
    elseif($s_type=='s'){
        $branchs=$db->selectAll($general->table(39));
        $general->arrayIndexChange($branchs,'bID');
        $q=array();
        $pq=array();
        $sf="sum(netAmount) as total,sum(totalCost) as totalCost,bID";
        if($date_between==1){
            $q[]="billingDate between ".$start." and ".$en;
            $pq[]="orderDate between ".$start." and ".$en;
        }
        $q[]='bID in('.implode(',',$pbStatus).')';
        $pq[]='bID in('.implode(',',$pbStatus).')';
        if($bID!=0){
            $q[]='bID='.$bID;
            $pq[]='bID='.$bID;
        }
        //$q[]='bID='.$bID;
        $sq=" where ".implode(' and ',$q);
        $spq=" where ".implode(' and ',$pq);
        $query = "SELECT $sf from sale ".$sq;
        $sales=$db->fetchQuery($query);
        $query = "SELECT sum(payableAmount) as total,bID from purchase ".$spq;
        $pur=$db->fetchQuery($query);
        $totalSale=0;
        $totalCost=0;
        //print_r($totalSale);
        if(1==2){ ?><script type="text/javascript"> var d= <?php } ?>
        {
            "status": 1,
            "message": "",
            "pdfPageType": "custom",
            "customWidth":"100",
            "customFontSize":"10",
            "customLeftMargin":"40",
            "upMainJson": "Yes",
            "htmlSetId":"income_statement",
            "tableClass":"only_show fht-table",
            "pdfName":"income statement",
            "extSig":"Yes",
            "tmeta":[
                {"title":"Income Statement"},
                {
                    "tf":"11",
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                        {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Summery"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"Description","pw":"auto","width":"300"}],
                "b":[{"t":"Amount Tk","pw":"30","class":"amount_td"}],
                "c":[{"t":"Amount Tk","pw":"30","class":"amount_td"}]
            }],
            "tbody":[
                <?php
                    foreach($sales as $s){
                        $totalSale+=$s['total'];
                        $totalCost+=$s['totalCost'];
                    ?>
                    {
                        "a":[{"t":"Total Sale","class":"boldIm","hrf":"<?=MODULE_INCOME_STATMENT?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>"}],
                        "b":[{"t":""}],
                        "c":[{"t":"<?=number_format($s['total'],2)?>","class":"boldIm"}]
                    },
                    <?php
                    }
                    //$grossProfit=$totalSale-$totalCost;
                    $grossProfit=$totalSale;
                ?>
                <?php
                    foreach($pur as $s){
                        $grossProfit-=$s['total'];
                    ?>
                    {
                        "a":[{"t":"Total Purches","class":"boldIm","hrf":"<?=MODULE_INCOME_STATMENT?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>"}],
                        "b":[{"t":""}],
                        "c":[{"t":"<?=number_format($s['total'],2)?>","class":"boldIm"}]
                    },
                    <?php
                    }
                    //$grossProfit=$totalSale-$totalCost;
                    /*{
                    "a":[{"t":"Cost of Goods Sold","class":"boldIm"}],
                    "b":[{"t":"<?=number_format($totalCost,2)?>","class":"boldIm"}],
                    "c":[{"t":""}]
                    },*/
                ?>

                {
                    "a":[{"t":"Gross Profit:","class":"boldIm"}],
                    "b":[{"t":"<?=number_format($grossProfit,2)?>","class":"boldIm"}],
                    "c":[{"t":""}]
                },
                {
                    "a":[{"t":""}],
                    "b":[{"t":""}],
                    "c":[{"t":""}]
                },
                {
                    "a":[{"t":"Total Expense:","class":"bold","tb":"y"}],
                    "b":[{"t":""}],
                    "c":[{"t":""}]
                },
                <?php
                    $exQuery='';
                    if($date_between==1){$exQuery.=" and ve.veTime between ".$start." and ".$en;}
                    if($bID!=0){$exQuery.=' and b.bID='.$bID;}
                    $sq1      = "SELECT (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance 
                    FROM ".$general->table(60)." le
                    left join ".$general->table(59)." ve on(ve.veID=le.veID)
                    left join ".$general->table(64)." l on(l.lID=le.lID)
                    left join ".$general->table(39)." b on(b.bID=ve.bID)
                    where b.bID in (".implode(',',$pbStatus).") and l.caID=";
                    $sq2=$exQuery.' group by l.lID having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0 ORDER BY b.bOrder ASC';


                    $totalExp=0;
                    $doctorHhounorium= $db->fetchQuery($sq1.'24'.$sq2);
                    $totaldoctorHhounorium=0;
                    foreach($doctorHhounorium as $l){
                        $totaldoctorHhounorium+=$l['balance'];
                    }

                    $totalExp+=$totaldoctorHhounorium;
                    //$totaldoctorHhounorium=-1*$totaldoctorHhounorium;
                ?>
                {
                    "a":[{"t":"Doctor Honorarium:"}],
                    "b":[{"t":"<?=number_format($totaldoctorHhounorium,2)?>","class":"amount_td"}],
                    "c":[{"t":""}]
                },
                <?php
                    $employeeSalary= $db->fetchQuery($sq1.'23'.$sq2);
                    $totaldoctorHhounorium=0;
                    foreach($employeeSalary as $l){
                        $totaldoctorHhounorium+=$l['balance'];
                    }

                    $totalExp+=$totaldoctorHhounorium;
                    //$totaldoctorHhounorium=-1*$totaldoctorHhounorium;
                ?>
                {
                    "a":[{"t":"Employee Salary:"}],
                    "b":[{"t":"<?=number_format($totaldoctorHhounorium,2)?>","class":"amount_td"}],
                    "c":[{"t":""}]
                },
                <?php
                    $otherIncome= $db->fetchQuery($sq1.'18'.$sq2);


                    $incomeTax  = $db->fetchQuery($sq1.'13'.$sq2);

                    $expLids=array();
                    /*$expTypes= $db->selectAll($general->table(114));
                    if(!empty($expTypes)){
                    foreach($expTypes as $ep){ 
                    $exld=$db->selectAll($general->table(115),' WHERE eaID ='.$ep['eaID'].' and bID in('.implode(',',$pbStatus).')');
                    if(!empty($exld)){
                    $general->arrayIndexChange($exld,'lID');
                    $exls=array_keys($exld);
                    $expLids=array_merge($expLids,$exls);
                    $query= "SELECT (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance 
                    FROM ".$general->table(60)." le
                    left join ".$general->table(59)." ve on(ve.veID=le.veID)
                    left join ".$general->table(64)." l on(l.lID=le.lID)
                    left join ".$general->table(39)." b on(b.bID=ve.bID)
                    where l.lID in (".implode(',',$exls).")".$exQuery." having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0 ORDER BY b.bOrder ASC";

                    $expence    = $db->fetchQuery($query);  
                    foreach($expence as $l){
                    $totalExp+=$l['balance'];

                    ?>
                    {
                    "a":[{"t":"<?=$ep['eaTitle']?>","hrf":"<?=MODULE_INCOME_STATMENT.'&ea='.$ep['eaID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>" ,"trg":"b"}],
                    "b":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                    "c":[{"t":""}]
                    },
                    <?php
                    }
                    }  
                    }  
                    }*/
                    $ol=$db->selectAll($general->table(64),'where caID in(25,26)');
                    if(!empty($ol)){
                        foreach($ol as $l){
                            $expLids[$l['lID']]=$l;
                        }
                    }
                    if(!empty($expLids)){
                        //print_r($expLids);
                        $query= "SELECT l.lID,(sum(le.leAmountDr)-sum(le.leAmountCr)) as balance 
                        FROM ".$general->table(60)." le
                        left join ".$general->table(59)." ve on(ve.veID=le.veID)
                        left join ".$general->table(64)." l on(l.lID=le.lID)
                        left join ".$general->table(39)." b on(b.bID=ve.bID)
                        where l.lID in(".implode(',',array_keys($expLids)).")
                        ".$exQuery."  group by l.lID having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0 ORDER BY b.bOrder ASC";

                        $expence    = $db->fetchQuery($query);  

                        foreach($expence as $l){
                            $totalExp+=$l['balance'];
                            //print_r($l);
                        ?>
                        {
                            "a":[{"t":"<?php echo $expLids[$l['lID']]['lTitle'];?>:"}],
                            "b":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                            "c":[{"t":""}]
                        },
                        <?php
                        }
                    }
                    $totalOpIncome=$grossProfit-$totalExp;
                ?>
                {
                    "a":[{"t":"Total:","class":"bold","tb":"y"}],
                    "b":[{"t":"<?=number_format($totalExp,2)?>","class":"amount_td bold","tb":"y"}],
                    "c":[{"t":""}]
                },
                {
                    "a":[{"t":"Total Operating Income:","class":"bold","tb":"y"}],
                    "b":[{"t":""}],
                    "c":[{"t":"<?=number_format($totalOpIncome,2)?>","class":"amount_td boldIm"}]
                },
                {
                    "a":[{"t":""}],
                    "b":[{"t":""}],
                    "c":[{"t":""}]
                },
                <?php

                    /* $totalOIncome=0;
                    foreach($otherIncome as $l){
                    $totalOIncome+=$l['balance'];
                    }
                    $totalOIncome=-1*$totalOIncome;
                    $tIncomeVefTax=($totalOIncome+$totalOpIncome);*/
                    /*{
                    "a":[{"t":"Total Other Income:","class":"boldIm"}],
                    "b":[{"t":""}],
                    "c":[{"t":"<?=number_format($totalOIncome,2)?>","class":"amount_td","class":"boldIm"}]
                    },*/
                ?>


                {
                    "a":[{"t":""}],
                    "b":[{"t":""}],
                    "c":[{"t":""}]
                },
                {
                    "a":[{"t":"Net Income Before Tax:","class":"boldIm"}],
                    "b":[{"t":""}],
                    <?php /*"c":[{"t":"<?=number_format($tIncomeVefTax,2)?>","class":"amount_td","class":"boldIm "}]*/?>
                    "c":[{"t":"<?=number_format($totalOpIncome,2)?>","class":"amount_td boldIm"}]
                },
                <?php
                    $totalITax=0;
                    foreach($incomeTax as $l){
                        $totalITax+=$l['balance'];
                    }
                ?>
                {
                    "a":[{"t":"Income Tax:"}],
                    "b":[{"t":""}],
                    "c":[{"t":"<?=number_format($totalITax,2)?>"}]
                },
                {
                    "a":[{"t":"Total Net Income:","class":"bold","tb":"y"}],
                    "b":[{"t":""}],
                    <?php /* "c":[{"t":"<?=number_format($tIncomeVefTax-$totalITax,2)?>","class":"bold","tb":"y"}]*/?>
                    "c":[{"t":"<?=number_format($totalOpIncome,2)?>","class":"bold","tb":"y"}]
                }
            ]
        }
    <?php  if(1==2){ ?></script><?php } 
    }
    else{
        if($bID==0){
            $branchs=$db->selectAll($general->table(39));
            $general->arrayIndexChange($branchs,'bID');
            $q=array();
            $sf="sum(netAmount) as total,sum(totalCost) as totalCost,bID";
            if($date_between==1){
                $q[]="billingDate between ".$start." and ".$en;
            }
            $q[]='bID in('.implode(',',$pbStatus).')';
            //$q[]='bID='.$bID;
            $sq=" where ".implode(' and ',$q).' group by bID';
            $query = "SELECT ".$sf." from sale ".$sq;
            $sales=$db->fetchQuery($query);
            $totalSale=0;
            $totalCost=0;
            //print_r($totalSale);
            if(1==2){ ?><script type="text/javascript"> var d= <?php } ?>
            {
                "status": 1,
                "message": "",
                "pdfPageType": "a4",
                "upMainJson": "Yes",
                "htmlSetId":"income_statement",
                "tableClass":"only_show fht-table",
                "pdfName":"income statement",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Income Statement"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                            {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"Branch","pw":"24"}],
                    "b":[{"t":"Description","pw":"auto","width":"300"}],
                    "c":[{"t":"Amount Tk","pw":"24","class":"amount_td"}],
                    "d":[{"t":"Amount Tk","pw":"24","class":"amount_td"}]
                }],
                "tbody":[
                    <?php
                        foreach($sales as $s){
                            $totalSale+=$s['total'];
                            $totalCost+=$s['totalCost'];
                        ?>
                        {
                            "a":[{"t":"<?=$branchs[$s['bID']]['bName']?>"}],
                            "b":[{"t":""}],
                            "c":[{"t":""}],
                            "d":[{"t":"<?=number_format($s['total'],2)?>"}]
                        },
                        <?php
                        }
                        $grossProfit=$totalSale-$totalCost;
                    ?>
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Total Sales","class":"bold","tb":"y"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=number_format($totalSale,2)?>","class":"bold","tb":"y"}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Cost of Goods Sold","class":"boldIm"}],
                        "d":[{"t":"<?=number_format($totalCost,2)?>","class":"boldIm"}],
                        "c":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Gross Profit:","class":"bold","class":"boldIm"}],
                        "d":[{"t":"<?=number_format($grossProfit,2)?>","class":"boldIm"}],
                        "c":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":""}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Expense:","class":"bold","tb":"y"}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    <?php
                        $exQuery='';
                        if($date_between==1){$exQuery.=" and ve.veTime between ".$start." and ".$en;}

                        $sq1      = "SELECT b.bName,l.lCode,l.lTitle,(sum(le.leAmountDr)-sum(le.leAmountCr)) as balance 
                        FROM ".$general->table(60)." le
                        left join ".$general->table(59)." ve on(ve.veID=le.veID)
                        left join ".$general->table(64)." l on(l.lID=le.lID)
                        left join ".$general->table(39)." b on(b.bID=ve.bID)
                        where b.bID in (".implode(',',$pbStatus).") and l.caID=";
                        $sq2=$exQuery.' group by l.lID having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0 ORDER BY b.bOrder ASC';

                        $expence    = $db->fetchQuery($sq1.'14'.$sq2);
                        $otherIncome= $db->fetchQuery($sq1.'18'.$sq2);
                        $incomeTax= $db->fetchQuery($sq1.'13'.$sq2);

                        $totalExp=0;
                        foreach($expence as $l){
                            $totalExp+=$l['balance'];
                        ?>
                        {
                            "a":[{"t":"<?=$l['bName']?>"}],
                            "b":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                            "c":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td "}],
                            "d":[{"t":""}]
                        },
                        <?php
                        }
                        $totalOpIncome=$grossProfit-$totalExp;
                    ?>
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Total Expense:","class":"bold","tb":"y"}],
                        "c":[{"t":"<?=number_format($totalExp,2)?>","class":"amount_td","class":"boldIm"}],
                        "d":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Net Operating Income:","class":"boldIm"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=number_format($totalOpIncome,2)?>","class":"amount_td","class":"boldIm"}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":""}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Other Income:","class":"boldIm"}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    <?php

                        $totalOIncome=0;
                        foreach($otherIncome as $l){
                            $balance=-($l['balance']);
                            //                                $balance=$l['balance'];
                            $totalOIncome+=$balance;
                        ?>
                        {
                            "a":[{"t":"<?=$l['bName']?>"}],
                            "b":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                            <?php                          
                            ?>
                            "c":[{"t":"<?=number_format($balance,2)?>","class":"amount_td"}],
                            "d":[{"t":""}]
                        },
                        <?php
                        }
                        $tIncomeVefTax=($totalOIncome+$totalOpIncome);
                    ?>

                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Total Other Income:","class":"boldIm"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=number_format($totalOIncome,2)?>","class":"amount_td","class":"boldIm"}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":""}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Net Income Before Tax:","class":"boldIm"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=number_format($tIncomeVefTax,2)?>","class":"amount_td","class":"boldIm"}]
                    },
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Income Tax:"}],
                        "c":[{"t":""}],
                        "d":[{"t":""}]
                    },
                    <?php
                        $totalITax=0;
                        foreach($incomeTax as $l){
                            $totalITax+=$l['balance'];
                        ?>
                        {
                            "a":[{"t":"<?=$l['bName']?>"}],
                            "b":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                            "c":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                            "d":[{"t":""}]
                        },
                        <?php
                        }
                    ?>
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"Net Income:","class":"bold","tb":"y"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=number_format($tIncomeVefTax-$totalITax,2)?>","class":"bold","tb":"y"}]
                    }
                ]
            }
        <?php  if(1==2){ ?></script><?php } 
        }
        else{
            if(in_array($bID,$pbStatus)){
                $q=array();
                $sf="sum(netAmount) as total,sum(totalCost) as totalCost";
                if($date_between==1){
                    $q[]="billingDate between ".$start." and ".$en;
                }
                $q[]='bID='.$bID;
                $sq=" where ".implode(' and ',$q);
                $query = "SELECT $sf from sale ".$sq;
                $sales=$db->fetchQuery($query);
                $totalSale=$sales[0]['total'];
                $totalCost=$sales[0]['totalCost'];
                $grossProfit=$totalSale-$totalCost;
                //print_r($totalSale);
                if(1==2){ ?><script type="text/javascript"> var d= <?php } ?>
                {
                    "status": 1,
                    "message": "",
                    "upMainJson": "Yes",
                    "pdfPageType": "a4",
                    "htmlSetId":"income_statement",
                    "tableClass":"only_show fht-table",
                    "pdfName":"income statement",
                    "tmeta":[
                        {"title":"Income Statement"},
                        {
                            "info":
                            [
                                {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                                {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"},
                                {"t":"Report Type","v":"Details"}
                            ]
                        }
                    ],
                    "thead":[{
                        "a":[{"t":"Description","pw":"auto","width":"300"}],
                        "b":[{"t":"","pw":"30"}],
                        "c":[{"t":"","pw":"30"}]
                    }],
                    "tbody":[
                        {
                            "a":[{"t":"Net Sales","class":"bold","tb":"y"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($totalSale,2)?>","class":"bold","tb":"y"}]
                        },
                        {
                            "a":[{"t":"Cost of Goods Sold","class":"boldIm"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($totalCost,2)?>"}]
                        },
                        {
                            "a":[{"t":"Gross Profit:"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($grossProfit,2)?>"}]
                        },
                        {
                            "a":[{"t":""}],
                            "b":[{"t":""}],
                            "c":[{"t":""}]
                        },
                        {
                            "a":[{"t":"Expense:","class":"bold","tb":"y"}],
                            "b":[{"t":""}],
                            "c":[{"t":""}]
                        },
                        <?php
                            $exQuery='';
                            if($date_between==1){$exQuery.=" and ve.veTime between ".$start." and ".$en;}

                            $sq1= "SELECT b.bName,l.lCode,l.lTitle,(sum(le.leAmountDr)-sum(le.leAmountCr)) as balance 
                            FROM ".$general->table(60)." le
                            left join ".$general->table(59)." ve on(ve.veID=le.veID)
                            left join ".$general->table(64)." l on(l.lID=le.lID)
                            left join ".$general->table(39)." b on(b.bID=ve.bID)
                            where b.bID =".$bID." and l.caID=";
                            $sq2=$exQuery.' group by l.lID having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0 ORDER BY b.bOrder ASC';

                            $expence    = $db->fetchQuery($sq1.'14'.$sq2);
                            $otherIncome= $db->fetchQuery($sq1.'18'.$sq2);
                            $incomeTax= $db->fetchQuery($sq1.'13'.$sq2);

                            $totalExp=0;
                            foreach($expence as $l){
                                $totalExp+=$l['balance'];
                            ?>
                            {
                                "a":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                                "b":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                                "c":[{"t":""}]
                            },
                            <?php
                            }
                            $totalOpIncome=$grossProfit-$totalExp;
                        ?>

                        {
                            "a":[{"t":"Total Expense:","class":"bold","tb":"y"}],
                            "b":[{"t":"<?=number_format($totalExp,2)?>","class":"amount_td"}],
                            "c":[{"t":""}]
                        },
                        {
                            "a":[{"t":"Net Operating Income:"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($totalOpIncome,2)?>","class":"amount_td bold"}]
                        },
                        {
                            "a":[{"t":""}],
                            "b":[{"t":""}],
                            "c":[{"t":""}]
                        },
                        {
                            "a":[{"t":"Other Income"}],
                            "b":[{"t":""}],
                            "c":[{"t":""}]
                        },
                        <?php
                            $totalOIncome=0;
                            foreach($otherIncome as $l){
                                $totalOIncome+=$l['balance'];
                            ?>
                            {
                                "a":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                                "b":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                                "c":[{"t":""}]
                            },
                            <?php
                            }
                            $tIncomeVefTax=($totalOIncome+$totalOpIncome);
                        ?>
                        {
                            "a":[{"t":"Total Other Income:"}],
                            "b":[{"t":"<?=number_format($totalOIncome,2)?>","class":"amount_td"}],
                            "c":[{"t":""}]
                        },
                        {
                            "a":[{"t":"Net Income Before Tax:"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($tIncomeVefTax,2)?>","class":"amount_td"}]
                        }, 
                        {
                            "a":[{"t":"Income Tax:"}],
                            "b":[{"t":""}],
                            "c":[{"t":""}]
                        },
                        <?php
                            $totalITax=0;
                            foreach($incomeTax as $l){
                                $totalITax+=$l['balance'];
                            ?>
                            {
                                "a":[{"t":"<?=$l['lTitle']?>:","href":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],
                                "b":[{"t":"<?=number_format($l['balance'],2)?>","class":"amount_td"}],
                                "c":[{"t":""}]
                            },
                            <?php
                            }
                        ?>
                        {
                            "a":[{"t":"Net Income:","class":"bold","tb":"y"}],
                            "b":[{"t":""}],
                            "c":[{"t":"<?=number_format($tIncomeVefTax-$totalITax,2)?>","class":"bold","tb":"y"}]
                        }
                    ]
                }
            <?php  if(1==2){ ?></script><?php } 
            }else{
            ?>
            {
            "status": "0",
            "htmlSetId":"finance_ledger_statment",
            "message": [{"m":"<h2>Invalid branch</h2>"}]
            }
            <?php
            }
        }
    }
?>