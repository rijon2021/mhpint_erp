<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){
        $q.=' and bID='.$bID.' group by bID,supID';
        $sl = 'sum(payableAmount) as total,sum(purPay) as purPay,(sum(payableAmount)-sum(purPay)) as due,bID,supID';
    }
    else{
        $q.= ' group by bID,supID';
        $sl = 'sum(payableAmount) as total,sum(purPay) as purPay,(sum(payableAmount)-sum(purPay)) as due,bID,supID';
    }
    $allPurchases=$db->selectAll($general->table(15),$q,$sl);
    $branchs=$db->selectAll($general->table(39),'where bID in('.implode(',',$pbStatus).')','bID,bName');
    $general->arrayIndexChange($branchs,'bID');  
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
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-10",
            "pdfName":"Purchase Summary All Supplier",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All Supplier"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"10","class":"no"}],
                "b":[{"t":"Branch","pw":"30","class":"no"}],
                "c":[{"t":"Supplier","pw":"auto","class":"no"}],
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
                        "c":[{"t":"<?=$erp->supplierNameByID($ap['supID'])?>"}],
                        <?=$erp->jsonPurchaseSummeryCommonTD($to,$ap)?>
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    }
                ?>
            ],
            "tfoot":[{
                "a":[{"t":"","pw":"auto"}],
                "b":[{"t":"TOTAL","pw":"auto"}],
                "c":[{"t":"","pw":"auto"}],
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
