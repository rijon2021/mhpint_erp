<?php
    if($bID==0){$q=' group by b.bID';}
    else{$q=' and b.bID='.$bID;}
    //sum((s.vat+s.tax)) as vatNtax,$sby = $_GET['sby'];
    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    /*if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    else{$searchOrder='';}*/ 

    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='desc';}

    if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_sl'){$searchOrder = ' order by sum(s.grandTotal) '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by sum(s.vat+s.tax) '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by sum(s.netAmount) '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sum(s.sPay) '.$orderBy;}
    elseif($sby=='sb_cs'){$searchOrder = ' order by sum(s.totalCost) '.$orderBy;}
    elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
    elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
    else{$searchOrder=' order by bOrder';}      

/*
    $sOrder=array(
        'sb_br'=>'b.bName',
        'sb_sl'=>'sum(s.grandTotal)',
        'sb_vt'=>'sum(s.vat+s.tax)',
        'sb_pb'=>'sum(s.netAmount)',
        'sb_pd'=>'sum(s.sPay)',
        'sb_du'=>'due',
        'sb_cs'=>'sum(s.totalCost)',
        'sb_gr'=>'gross',
        'sb_pt'=>'ptg',
    );
    $searchOrder=$general->searchOrder($sby,$ord,$sOrder);    */


    $query='
    SELECT 
    b.bName,s.bID,b.bOrder,
    sum(s.grandTotal) as grandTotal,
    sum(s.vat+s.tax) as vatNtax,
    sum(s.netAmount) as total,
    sum(s.totalCost) as totalCost,
    sum(s.sPay) as sPay,
    (sum(s.netAmount)-sum(s.sPay)) as due,
    (sum(s.netAmount)-sum(s.totalCost)) as gross,
    (((sum(s.netAmount)-sum(s.totalCost))/sum(s.totalCost))*100) as ptg
    FROM sale s
    inner join '.$general->table(39).' b on (b.bID=s.bID)
    where s.billingDate between '.$start.' and '.$en.$q.$searchOrder.'
    ';
    $tSale=$db->fetchQuery($query);
    if(!empty($tSale)){
        if(1==2){ ?><script type="text/javascript"> var d=<?php }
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
            "pdfName":"Profit Summery  Gross Profit",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Profit Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Gross Profit"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"auto","onClick":"profit_summery_report_for_branch"}],
                <?=$erp->jsonProfitSummeryCommonTH()?>
            }],
            "tbody":[
                <?php
                    $to=$erp->profitSummeryTotalArray();
                    $count=count($tSale);
                    $i=1;
                    foreach($tSale as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        <?php /* "b":[{"t":"<?=$ap['bName']?>","onclickArg":"<?=$ap['bID']?>"}], */?>
                        "b":[{"t":"<?=$ap['bName']?>","hrf":"<?=MODULE_PROFIT_SUMMARY.'&acc_branch='.$ap['bID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&filter_by=all_cus"}],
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
        if(1==2){ ?></script><?php }
    }
    else{
    ?>
    {
    "status": "0",
    "htmlSetId":"profit_summery_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
