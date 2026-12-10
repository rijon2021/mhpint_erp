<?php
    $q[]='s.billingDate between '.$start.' and '.$en.' and s.sRepBy='.UID;
    if($filter_by=='cus_sale_prd'){
        $q[]='s.cID='.$filter_sub;
        $sdType='Customers - Products';
    }
    else{
        $sdType='Salespersons - Products';
    }
    if($bID!=0){$q[]='s.bID='.$bID;}
    $sq="where ".implode(' and ',$q);
    $pInvoices = $db->selectAll($general->table(30).' s ',$sq,'sID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['sID'];}
    $lq='';
    $lq.= ' group by bID,pID';
    $sl = 'bID,pcTitle,prdCode,pPartNo,pName,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pis)){
        $allPurchases=$db->selectAll($general->table(106),'where sID in('.implode(',',$pis).')'.$lq,$sl);
        $general->arrayIndexChange($pInvoices,'sID');
    }else{$allPurchases=array();}
    if(!empty($allPurchases)){
        $branchs=$db->selectAll($general->table(39),'','bID,bName');
        $general->arrayIndexChange($branchs,'bID');
        if(1==2){ ?><script type="text/javascript"> var d= <?php }
        ?>{
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"salesperson_sales_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table",
            "pdfName":"Salesperson Sales Report <?=$sdType?>",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Salesperson Sale Report"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"<?=$sdType?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "c":[{"t":"Category","pw":"20"}],
                "d":[{"t":"Product ID","pw":"20"}],
                "e":[{"t":"Part","pw":"20"}],
                "f":[{"t":"Item","pw":"auto"}],
                "g":[{"t":"Qnty","class":"amount_td","pw":"20"}],
                "h":[{"t":"Invoice","class":"amount_td","pw":"20"}],
                "i":[{"t":"Total","class":"amount_td","pw":"20"}]
            }],
            "tbody":[
                <?php
                    $total=0;
                    $tQty=0;
                    $tInv=0;
                    $count=count($allPurchases);
                    $i=1;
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
                    "tableClass":"table table-striped",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Qnty"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tQty?>"}]},
                        {"a":[{"t":"Invoice"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tInv?>"}]},
                        {"a":[{"t":"Total"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($total,2)?>"}]}
                    ]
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
    "htmlSetId":"salesperson_sales_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>