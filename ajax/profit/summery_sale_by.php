<?php
    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_dt'){$searchOrder = ' order by u.uFullName '.$orderBy;}
    elseif($sby=='sb_sl'){$searchOrder = ' order by total '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by vatNtax '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sPay '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
    elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
    elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
    elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
    else{$searchOrder=' order by b.bOrder ';}
    if($bID!=0){$q=' and b.bID='.$bID;}else{$q='';}
    $query = '
    select
    b.bName,b.bOrder,u.uFullName,
    sum(s.grandTotal) as grandTotal,
    sum(s.vat+s.tax) as vatNtax,
    sum(s.netAmount) as total,sum(s.totalCost) as totalCost,sum(s.sPay) as sPay,s.createdBy as uID,
    (sum(s.netAmount)-sum(s.sPay)) as due,
    (sum(s.netAmount)-sum(s.totalCost)) as gross,
    (((sum(s.netAmount)-sum(s.totalCost))/sum(s.totalCost))*100) as ptg
    from '.$general->table(30).' s
    left join '.$general->table(39).' b on(b.bID=s.bID)
    left join '.$general->table(17).' u on(u.uID=s.sRepBy)
    where s.billingDate between '.$start.' and '.$en.$q.'
    group by s.sBy,s.bID'.$searchOrder;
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
            "pdfName":"Profit Summery All Salespersons",
                "tmeta":[
                    {"title":"Profit Summery"},
                    {
                        "info":
                        [
                            {"t":"Report Type","v":"All Salespersons"},
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                "c":[{"t":"Sales By","sby":"sb_dt","pw":"auto"}],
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
                        "c":[{"t":"<?=$ap['uFullName']?>"}],
                        "c":[{"t":"<?=$ap['uFullName']?>"}],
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