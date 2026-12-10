<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and supID='.$filter_sub.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){
        $q.=' and bID='.$bID;
    }
    $pInvoices = $db->selectAll($general->table(15),$q,'purID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['purID'];}
    $lq='';
    $lq.= ' group by bID,pID';
    $sl = 'bID,pcTitle,prdCode,pPartNo,pName,sum(invoiceQuantity) as quantity,count(purID) as tInvoice,sum(amount) as amount';
    if(!empty($pis)){
        $allPurchases=$db->selectAll($general->table(105),'where purID in('.implode(',',$pis).')'.$lq,$sl);
        $general->arrayIndexChange($pInvoices,'purID');
    }else{$allPurchases=array();}
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');   
    if(!empty($allPurchases)){
        if(1==2){ ?> <script type="text/javascript"> var d= <?php }
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-10",
            "pdfName":"Purchase Summary Supplier (Purchase Product)",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Supplier (Purchase Product)"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "c":[{"t":"Category","pw":"20"}],
                "d":[{"t":"Product ID","pw":"20"}],
                "e":[{"t":"Part","pw":"14"}],
                "f":[{"t":"Item","pw":"24"}],
                "g":[{"t":"Qnty","class":"amount_td","pw":"16"}],
                "h":[{"t":"Invoice","class":"amount_td","pw":"16"}],
                "i":[{"t":"Total","class":"amount_td","pw":"24"}]
            }],
            "tbody":[
                <?php
                    $to=$erp->saleSummeryTotalArray();
                    $count=count($allPurchases);
                    $i=1;
                    $total=0;
                    $tQty=0;
                    $tInv=0;
                    foreach($allPurchases as $ap){
                        $total+=$ap['amount'];
                        $tQty+=$ap['quantity'];
                        $tInv+=$ap['tInvoice'];
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                        "c":[{"t":"<?=$ap['pcTitle']?>"}],
                        "d":[{"t":"<?=$ap['prdCode']?>"}],
                        "e":[{"t":"<?=$ap['pPartNo']?>"}],
                        "f":[{"t":"<?=$ap['pName']?>"}],
                        "g":[{"t":"<?=$ap['quantity']?>"}],
                        "h":[{"t":"<?=$ap['tInvoice']?>"}],
                        "i":[{"t":"<?=number_format($ap['amount'],2)?>"}]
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
                "f":[{"t":""}],
                "g":[{"t":"<?=$tQty?>"}],
                "h":[{"t":"<?=$tInv?>"}],
                "i":[{"t":"<?=number_format($total,2)?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"<b>Qnty</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=$tQty?></b>","class":"amount_td"}]},
                        {"a":[{"t":"<b>Invoice</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=$tInv?></b>","class":"amount_td"}]},
                        {"a":[{"t":"<b>Total</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=number_format($total,2)?></b>","class":"amount_td"}]}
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