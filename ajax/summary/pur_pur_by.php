<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$q.=' and bID='.$bID;}
    $lq='';
    $lq.= ' group by createdBy,bID';
    $sl = 'bID,sum(payableAmount) as total,sum(purPay) as purPay,(sum(payableAmount)-sum(purPay)) as due,createdBy as uID';

    $allPurchases=$db->selectAll($general->table(15),$q.$lq,$sl);
    $general->arrayIndexChange($pInvoices,'uID');
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');
    $pu=array();
    if(!empty($allPurchases)){
        foreach($allPurchases as $ap){
            $pu[]=$ap['uID'];
        }
        $u=$db->selectAll($general->table(17),'where uID in('.implode(',',$pu).')');
        $general->arrayIndexChange($u,'uID');
    }
    if(!empty($allPurchases)){
        foreach($allPurchases as $ap){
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
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-10",
            "pdfName":"Purchase Summary All Purchase By",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All Purchase By"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "c":[{"t":"Purchase By","pw":"24"}],
                <?=$erp->jsonPurchaseSummeryCommonTH()?>
            }],
            "tbody":[
                <?php
                    $to=$erp->purchaseSummeryTotalArray();
                    $count=count($allPurchases);
                    $i=1;
                    foreach($allPurchases as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                        "c":[{"t":"<?=$u[$ap['uID']]['uFullName']?>"}],
                        <?=$erp->jsonPurchaseSummeryCommonTD($to,$ap)?>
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
                <?=$erp->jsonPurchaseSummeryTotalTD($to)?>
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[<?=$erp->jsonPurchaseSummeryTotal($to)?>]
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
    "htmlSetId":"pur_summary_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>