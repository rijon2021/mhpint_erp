<?php

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
    elseif($sby=='sb_ii'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
    elseif($sby=='sb_sl'){$searchOrder = ' order by s.netAmount '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by s.sPay '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by s.due '.$orderBy;}
    elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
    elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
    elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
    else{$searchOrder='';}

    $query = '
    select
    b.bName, 
    s.invoiceNumber,
    s.grandTotal,
    sum(s.vat+s.tax) as vatNtax,
    s.billingDate,s.cID,s.netAmount as total,s.sPay,s.totalCost,
    (s.netAmount-s.sPay) as due, 
    (s.netAmount-s.totalCost)  as gross,
    (((s.netAmount-s.totalCost)/s.totalCost)*100) as ptg
    from '.$general->table(30).' s
    left join '.$general->table(39).' b on(b.bID=s.bID)
    where s.billingDate between '.$start.' and '.$en.'
    and s.cID='.$filter_sub.' group by s.invoiceNumber'.$searchOrder;
    $allPurchases=$db->fetchQuery($query);
    if(!empty($allPurchases)){
        $c=$erp->customerInfoByID($filter_sub);
        $cName = $c['cCompanyName'];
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
            "pdfName":"Profit Summery Customers <?=$cName?>",
            "tmeta":[
                {"title":"Profit Summery"},
                {
                    "info":
                    [
                        {"t":"Report Type","v":"Customers (<?=$cName?>)"},
                        {"t":"Branch","v":"<?=$erp->branchNameByID($c['bID'])?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                "c":[{"t":"Invoice Date","sby":"sb_dt","pw":"25"}],
                "d":[{"t":"Invoice ID","sby":"sb_ii","pw":"25"}],
                "e":[{"t":"Customer","pw":"auto"}],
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
                        "c":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                        "d":[{"t":"<?=$ap['invoiceNumber']?>"}],
                        "e":[{"t":"<?=$cName?>"}],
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
                "e":[{"t":""}],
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
?>