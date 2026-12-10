<?php
    $q=array();
    $q[] = 's.billingDate between '.$start.' and '.$en;
    if($bID!=0){$q[]=' s.bID='.$bID;}
    $q[]='s.bID in('.implode(',',$pbStatus).')';

    $uID = intval($_GET['filter_sub']);
    $u=$erp->userInfoByID($uID);
    if(!empty($u)){
        $q[]='s.sRepBy='.$uID;
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
        if($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by s.netAmount '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by total '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_co'){$searchOrder = ' order by s.totalCost '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        else{$searchOrder='';}
        $sq=' where '.implode(' and ',$q);
        $query='
        SELECT
        b.bName,
        s.grandTotal,
        sum(s.vat+s.tax) as vatNtax,
        s.invoiceNumber,s.billingDate,s.cID,s.netAmount as total,s.sPay,s.totalCost,
        c.cCompanyName,
        (s.netAmount-s.sPay) as due, 
        (s.netAmount-s.totalCost)  as gross,
        (((s.netAmount-s.totalCost)/s.totalCost)*100) as ptg
        from '.$general->table(30).' s
        left join '.$general->table(39).' b on(b.bID=s.bID)
        left join '.$general->table(22).' c on (s.cID=c.cID)
        '.$sq.' group by s.invoiceNumber'.$searchOrder;
        $allPurchases=$db->fetchQuery($query);

        if(!empty($allPurchases)){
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
            "pdfName":"Profit Summery Salesperson (<?=$u['uFullName']?>)",
                "tmeta":[
                    {"title":"Profit Summery"},
                    {
                        "info":
                        [
                            {"t":"Report Type","v":"Salesperson (<?=$u['uFullName']?>)"},
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"7"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"17"}],
                    "c":[{"t":"Invoice ID","sby":"sb_in","pw":"24"}],
                    "d":[{"t":"Invoice Date","sby":"sb_dt","pw":"20"}],
                    "e":[{"t":"Customer","sby":"sb_cs","pw":"auto"}],
                    <?=$erp->jsonProfitSummeryCommonTH(',')?>
                    "f":[{"t":"Salesperson","pw":"25"}]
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
                            "c":[{"t":"<?=$ap['invoiceNumber']?>"}],
                            "d":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                            "e":[{"t":"<?=$ap['cCompanyName']?>"}],
                            <?=$erp->jsonProfitSummeryCommonTD($to,$ap,',')?>
                            "f":[{"t":"<?=$u['uFullName']?>"}]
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
                    <?=$erp->jsonProfitSummeryTotalTD($to,',')?>
                    "f":[{"t":""}]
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
    }else{
    ?>
    {
    "status": "0",
    "htmlSetId":"profit_summery_report",
    "message": [{"m":"Invalid SALESPERSON"}]
    }
    <?php
    }
?>