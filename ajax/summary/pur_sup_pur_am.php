<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and supID='.$filter_sub.' and bID in('.implode(',',$pbStatus).')';
    $lq='';
    if($bID!='0'){$q.=' and bID='.$bID;}
    //$lq.= ' group by bID,supID';
    $sl = 'invoiceNumber,pmDate,supInvNo,orderDate,supID,payableAmount as total,bID,purPay,(payableAmount-purPay) as due';

    $allPurchases=$db->selectAll($general->table(15),$q.$lq,$sl);

    $branchs=$db->selectAll($general->table(39),'','bID,bName');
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
            "pdfName":"Purchase Summary Supplier (Purchase Amount)",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Supplier (Purchase Amount)"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"7"}],
                "b":[{"t":"Branch","pw":"16"}],
                "g":[{"t":"Sup Invoice ID","pw":"10"}],
                "c":[{"t":"Invoice ID","pw":"24"}],
                "d":[{"t":"Invoice Date","pw":"20"}],
                "e":[{"t":"Supplier","pw":"16"}],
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
                        <?php
                            $dueDate=$general->make_date_difference(TIME,$ap['orderDate']);
                            $dueDate=intval($dueDate);
                            if($dueDate>=$ap['pmDate'] && $ap['due']>0){
                            ?>
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                            "g":[{"t":"<?=$ap['supInvNo']?>"}],
                            "c":[{"t":"<?=$ap['invoiceNumber']?>","class":"invz"}],
                            "d":[{"t":"<?=$general->make_date($ap['orderDate'],'d')?>"}],
                            "e":[{"t":"<?=$erp->supplierNameByID($ap['supID'])?>"}],
                            <?=$erp->jsonPurchaseSummeryCommonTD($to,$ap)?>
                            <?php
                            }
                            else{
                            ?>
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                            "g":[{"t":"<?=$ap['supInvNo']?>"}],
                            "c":[{"t":"<?=$ap['invoiceNumber']?>"}],
                            "d":[{"t":"<?=$general->make_date($ap['orderDate'],'d')?>"}],
                            "e":[{"t":"<?=$erp->supplierNameByID($ap['supID'])?>"}],
                            <?=$erp->jsonPurchaseSummeryCommonTD($to,$ap)?>
                            <?php
                            }
                        ?>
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
                "g":[{"t":""}],
                "c":[{"t":""}],
                "d":[{"t":""}],
                "e":[{"t":""}],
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