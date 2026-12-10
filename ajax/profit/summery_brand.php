<?php
    $sdType='By Brand';
    $q='';
    if($bID!=0){$q.=' and s.bID='.$bID;}
    if($profit_summery=="brand"){
        if($_GET['brand']!=0){
            $q.=' and p.brID='.intval($_GET['brand']);
        }
    }

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by sd.bName '.$orderBy;}
    elseif($sby=='sb_ct'){$searchOrder = ' order by sd.pcTitle '.$orderBy;}
    elseif($sby=='sb_qt'){$searchOrder = ' order by SUM(sd.quantity) '.$orderBy;}
    elseif($sby=='sb_in'){$searchOrder = ' order by COUNT(s.invoiceNumber) '.$orderBy;}
    elseif($sby=='sb_sl'){$searchOrder = ' order by SUM(sd.amount) '.$orderBy;}
    elseif($sby=='sb_cs'){$searchOrder = ' order by SUM(sd.totalCost) '.$orderBy;}
    elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
    elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
    else{$searchOrder='';}

    $query='
    SELECT
    sd.bName,
    p.brID,sd.brTitle,p.pcID,sd.pcTitle,
    SUM(sd.amount) as netAmount,
    SUM(sd.quantity) AS quantity,
    COUNT(s.invoiceNumber) AS tInvoice,
    SUM(sd.cost) AS totalCost,
    (SUM(sd.amount)- SUM(sd.cost)) AS gross,
    (((SUM(sd.amount)- SUM(sd.cost))/SUM(sd.cost))*100) AS ptg
    FROM '.$general->table(106).' sd
    LEFT JOIN '.$general->table(30).' s ON(s.sID=sd.sID)
    left join '.$general->table(8).' p on(p.pID=sd.pID)
    where s.billingDate between '.$start.' and '.$en.$q;
    if($filter_sub==1){
        $query.=' GROUP BY sd.pcID '.$searchOrder;
    }
    else{
        $query.=' GROUP BY sd.pcID '.$searchOrder;
    }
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
            "pdfName":"Profit Summery <?=$sdType?>",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Profit Summery"},
                {
                    "info":
                    [
                        {"t":"Report Type","v":"<?=$sdType?>"},
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                <?php if($filter_sub==2){ ?>"b":[{"t":"Branch","sby":"sb_br","pw":"20"}], <?php ; } ?>
                "j":[{"t":"Brand","sby":"sb_qt","pw":"20"}],
                "c":[{"t":"Category","sby":"sb_ct","pw":"auto","onClick":"profit_summery_report","onClickArg":"'',''"}],
                "d":[{"t":"Qnty","sby":"sb_qt","class":"amount_td","pw":"20"}],
                "e":[{"t":"Invoice","sby":"sb_in","class":"amount_td","pw":"20"}],
                "f":[{"t":"Sales","sby":"sb_sl","class":"amount_td","pw":"20"}],
                "g":[{"t":"Cost","sby":"sb_cs","class":"amount_td","pw":"20"}],
                "h":[{"t":"Gross","sby":"sb_gr","class":"amount_td","pw":"20"}],
                "i":[{"t":"Ptg","sby":"sb_pt","class":"amount_td","pw":"20"}]
            }],
            "tbody":[
                <?php
                    $count=count($allSales);
                    $i=1;
                    $tGross=0;
                    $tCost=0;
                    $total=0;
                    $tQty=0;
                    $tInv=0;
                    foreach($allSales as $ap){
                        $gross  =$ap['netAmount']-$ap['totalCost'];
                        $ptg    =$erp->profitPTGCalculate($ap['totalCost'],$gross);
                        $total  +=$ap['netAmount'];
                        $tGross +=$gross;
                        $tCost  +=$ap['totalCost'];
                        $tQty   +=$ap['quantity'];
                        $tInv   +=$ap['tInvoice'];
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        <?php if($filter_sub==2){ ?> "b":[{"t":"<?=$ap["bName"]?>"}],<?php ;} ?>
                        "j":[{"t":"<?=$ap['brTitle']?>"}],
                        "c":[{"t":"<?=$ap['pcTitle']?>","onclickArg":",'<?=$ap['pcID']?>'"}],
                        "d":[{"t":"<?=$ap['quantity']?>"}],
                        "e":[{"t":"<?=$ap['tInvoice']?>"}],
                        "f":[{"t":"<?=number_format($ap['netAmount'],2)?>"}],
                        "g":[{"t":"<?=number_format($ap['totalCost'],2)?>"}],
                        "h":[{"t":"<?=number_format($gross,2)?>"}],
                        "i":[{"t":"<?=number_format($ptg,2)?>%"}]
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    }
                ?>
            ],
            "tfoot":[
                {
                    "a":[{"t":""}],
                    "b":[{"t":"TOTAL"}],
                    "j":[{"t":""}],
                    <?php if($filter_sub==2){ ?>"c":[{"t":""}],<?php ;} ?>
                    "d":[{"t":"<?=$tQty?>"}],
                    "e":[{"t":"<?=$tInv?>"}],
                    "f":[{"t":"<?=number_format($total,2)?>"}],
                    "g":[{"t":"<?=number_format($tCost,2)?>"}],
                    "h":[{"t":"<?=number_format($tGross,2)?>"}],
                    "i":[{"t":"<?=number_format($erp->profitPTGCalculate($tCost,$tGross),2)?>%"}]
                }
            ],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Sales"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]},
                        {"a":[{"t":"Cost"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($tCost,2)?>","class":"amount_td"}]},
                        {"a":[{"t":"Gross"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($tGross,2)?>","class":"amount_td"}]},
                        {"a":[{"t":"Ptg"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($erp->profitPTGCalculate($tCost,$tGross),2)?>%","class":"amount_td"}]}
                    ]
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