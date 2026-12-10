<?php
    $q = 'where s.billingDate between '.$start.' and '.$en;
    $lq=' and s.bID in('.implode(',',$pbStatus).')';
    $lq.= ' group by s.sRepBy ';
    $sl = 'b.bName,u.uFullName,s.bID,sum(s.grandTotal) as grandTotal,sum(s.sPay) as sPay,(sum(s.netAmount)-sum(s.sPay)) as due,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,s.sRepBy as uID';

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}

    if($sby=='sb_sl'){$searchOrder = ' order by sum(grandTotal) '.$orderBy;}
    elseif($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by sum(vat+tax) '.$orderBy;}
    elseif($sby=='sb_sa'){$searchOrder = ' order by u.uFullName '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by sum(netAmount) '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sum(sPay) '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
    else{$searchOrder=' order by b.bOrder '.$orderBy;}
    $query='
    select
    b.bOrder,'.$sl.'
    from '.$general->table(30).' s
    left join '.$general->table(39).' b on(b.bID=s.bID)
    left join '.$general->table(17).' u on(u.uID=s.sRepBy)
    '.$q.$lq.$searchOrder;
    $tSale=$db->fetchQuery($query);
    //$tSale=$db->selectAll($general->table(30),$q.$lq.$searchOrder,$sl);
    $general->arrayIndexChange($pInvoices,'uID');
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');
    $pu=array();
    if(!empty($tSale)){
        foreach($tSale as $ap){
            $pu[]=$ap['uID'];
        }
        $u=$db->selectAll($general->table(17),'where uID in('.implode(',',$pu).')');
        $general->arrayIndexChange($u,'uID');
   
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
            "htmlSetId":"sale_summery_report",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"sale_summery_report",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "divClass":"report_table col-lg-10",
            "pdfName":"Sales Summery All Salespersons",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All Salespersons"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"10","class":"no"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"20","class":"no"}],
                "c":[{"t":"Sales By","sby":"sb_sa","pw":"auto","class":"no"}],
                <?=$erp->jsonSaleSummeryCommonTH()?>
            }],
            "tbody":[
                <?php
                    $to=$erp->saleSummeryTotalArray();
                    $count=count($tSale);
                    $i=1;
                    foreach($tSale as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                        "c":[{"t":"<?=$u[$ap['uID']]['uFullName']?>"}],
                        <?=$erp->jsonSaleSummeryCommonTD($to,$ap)?>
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
                <?=$erp->jsonSaleSummeryTotalTD($to)?>
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[<?=$erp->jsonSaleSummeryTotal($to)?>]
                }
            }]
        }
        <?php
            if(1==2){
            ?>
        </script>
        <?php
        }
    }
    else{
    ?>
    {
    "status": "0",
    "htmlSetId":"sale_summery_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>