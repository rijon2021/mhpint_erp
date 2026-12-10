<?php
    $q=array();
    $q[] = 's.billingDate between '.$start.' and '.$en;
    if($bID!=0){$q[]=' s.bID='.$bID;}
    $q[]='s.bID in('.implode(',',$pbStatus).')';

    $lq='';
    $cc=$db->selectAll($general->table(40),'','max(ccID) as ccID');

//    if($filter_sub<=$cc[0]['ccID']){
    if($filter_sub==0){
        $lq.=' group by s.bID,cc.ccID';
        $sq='where '.implode(' and ',$q);
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
        elseif($sby=='sb_ct'){$searchOrder = ' order by ccTitle '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by grandTotal '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by total '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by sPay '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        elseif($sby=='sb_vt'){$searchOrder = ' order by vatNtax '.$orderBy;}
        else{$searchOrder=' order by b.bOrder ';}
        if($searchOrder!=''){$lq.= $searchOrder;}
       
        $query='SELECT 
        sum(s.grandTotal) as grandTotal,
        sum(s.vat+s.tax) as vatNtax,
        sum(s.netAmount) as total,
        sum(s.totalCost) as totalCost,
        sum(s.sPay) as sPay,
        (sum(s.netAmount)-sum(s.sPay)) as due,
        (sum(s.netAmount)-sum(s.totalCost)) as gross,
        (((sum(s.netAmount)-sum(s.totalCost))/sum(s.totalCost))*100) as ptg,
        s.bID,s.cID,s.billingDate,
        cc.ccTitle,cc.ccID,
        b.bName,b.bOrder
        FROM '.$general->table(30).' s
        left join '.$general->table(22).' c on (s.cID=c.cID)
        left join '.$general->table(40).' cc on (c.ccID=cc.ccID)
        left join '.$general->table(39).' b on (b.bID=s.bID)
        '.$sq.$lq;
        $allPurchases=$db->fetchQuery($query);

        if(1==2){
        ?>
        <script type="text/javascript">
            var d=
            <?php
            }
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"profit_summery_report",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"profit_summery_report",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "divClass":"report_table",
            "pdfName":"Profit Summery All Customers Summery",
            "tmeta":[
                {"title":"Profit Summery"},
                {
                    "info":
                    [
                        {"t":"Report Type","v":"All Customers (Summery)"},
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                "c":[{"t":"Category","sby":"sb_ct","pw":"auto"}],
                <?=$erp->jsonProfitSummeryCommonTH()?>
            }],
            "tbody":[
                <?php
                    $to=$erp->profitSummeryTotalArray();
                    $count=count($allPurchases);
                    $i=1;
                    foreach($allPurchases as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$ap['bName']?>"}],
                        "c":[{"t":"<?=$ap['ccTitle']?>","hrf":"<?=MODULE_PROFIT_SUMMARY.'&acc_branch='.$ap['bID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&filter_by=all_cus&custom_filter=<?=$ap['ccID']?>"}],
                        <?=$erp->jsonProfitSummeryCommonTD($to,$ap)?>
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
                "c":[{"t":""}],
                <?=$erp->jsonProfitSummeryTotalTD($to)?>
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[<?=$erp->jsonProfitSummeryTotal($to)?>]
                }
            }]
        }
        <?php
            if(1==2){
            ?>
        </script>
        <?php
        }
    }//All customer summery and All Customer Customer Category
    else{
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
        elseif($sby=='sb_lg'){$searchOrder = ' order by c.lCode '.$orderBy;}
        elseif($sby=='sb_cn'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by grandTotal '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by total '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by sPay '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        else{$searchOrder='';}

        if($filter_sub<=$cc[0]['ccID']){
            $q[]='c.ccID='.$filter_sub;
        }
        $sq='where '.implode(' and ',$q);
        $query = '
        select
        sum(s.grandTotal) as grandTotal,
        sum(s.vat+s.tax) as vatNtax,
        sum(s.netAmount) as total,
        sum(s.totalCost) as totalCost,
        sum(s.sPay) as sPay,
        b.bName,c.cCompanyName,c.lCode,
        (sum(s.netAmount)-sum(s.sPay)) as due,
        (sum(s.netAmount)-sum(s.totalCost)) as gross,
        (((sum(s.netAmount)-sum(s.totalCost))/sum(s.totalCost))*100) as ptg
        from sale s
        inner join '.$general->table(39).' b on (b.bID=s.bID)
        inner join '.$general->table(22).' c on (c.cID=s.cID)
        '.$sq.'
        group by s.cID,s.bID
        '.$searchOrder;
        $allSales=$db->fetchQuery($query);
        if(!empty($allSales)){
            if(1==2){
            ?>
            <script type="text/javascript">
                var d=
                <?php
                }
            ?>
            {
                "status":1,
                "message":"",
                "fixedHeader":"",
                "upMainJson":"Yes",
                "htmlSetId":"profit_summery_report",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"profit_summery_report",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "divClass":"report_table",
                "pdfType":"cell",
                "tmeta":[
                    {"title":"Profit Summery"},
                    {
                        "info":
                        [
                            {"t":"Report Type","v":"All Customers (Details)"},
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"10"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                    "c":[{"t":"Customer Id","sby":"sb_lg","pw":"20"}],
                    "d":[{"t":"Customer","sby":"sb_cn","pw":"auto"}],
                    <?=$erp->jsonProfitSummeryCommonTH()?>
                }],
                "tbody":[
                    <?php
                        $to=$erp->profitSummeryTotalArray();
                        $count=count($allSales);
                        $i=1;
                        foreach($allSales as $ap){
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$ap['bName']?>"}],
                            "c":[{"t":"<?=$ap['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
                            "d":[{"t":"<?=$ap['cCompanyName']?>"}],
                            <?=$erp->jsonProfitSummeryCommonTD($to,$ap)?>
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
                    "c":[{"t":""}],
                    "d":[{"t":""}],
                    <?=$erp->jsonProfitSummeryTotalTD($to)?>
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[<?=$erp->jsonProfitSummeryTotal($to)?>]
                    }
                }]
            }
            <?php
                if(1==2){
                ?>
            </script>
            <?php
            }
        }else{
        ?>
        {
        "status": "0",
        "htmlSetId":"profit_summery_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }//All Customer Details
?>