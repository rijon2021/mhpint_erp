<?php
    $q=array();
    $q[]='s.billingDate between '.$start.' and '.$en.' and s.sRepBy='.UID;
    if($bID!=0){$q[]='s.bID='.$bID;}
    $sq="where ".implode(' and ',$q);
    $query="
    SELECT sum(s.grandTotal) as grandTotal,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,sum(s.sPay) as sPay,(sum(s.netAmount)-sum(s.sPay)) as due,
    c.cCompanyName,c.lCode,
    b.bName
    FROM ".$general->table(30)." s
    left join ".$general->table(22)." c on(c.cID=s.cID)
    left join ".$general->table(39)." b on(b.bID=s.bID)
    ".$sq.'  group by s.cID';
    $allPurchases=$db->fetchQuery($query);
    if(!empty($allPurchases)){
        if(1==2){ ?><script type="text/javascript"> var d= <?php }
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"salesperson_sales_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table",
            "pdfName":"Salesperson Sales Report All Customer",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Salesperson Sale Report"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All customer"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "c":[{"t":"Customer Id","pw":"20"}],
                "d":[{"t":"Customer","pw":"auto"}],
                "e":[{"t":"Sales","pw":"20","class":"amount_td"}],
                "f":[{"t":"Vat & Tax","pw":"20","class":"amount_td"}],
                "g":[{"t":"Payable","pw":"20","class":"amount_td"}],
                "h":[{"t":"Paid","pw":"20","class":"amount_td"}],
                "i":[{"t":"Due","pw":"20","class":"amount_td"}]
            }],
            "tbody":[
                <?php
                    $grandTotal=0;
                    $vatNtax=0;
                    $total=0;
                    $tPay=0;
                    $tDue=0;
                    $count=count($allPurchases);
                    $i=1;
                    foreach($allPurchases as $ap){
                        $vatNtax+=$ap['vatNtax'];
                        $grandTotal+=$ap['grandTotal'];
                        $total+=$ap['total'];
                        $tPay+=$ap['sPay'];
                        $tDue+=$ap['due'];
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$ap['bName']?>"}],
                        "c":[{"t":"<?=$ap['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>"}],
                        "d":[{"t":"<?=$ap['cCompanyName']?>"}],
                        "e":[{"t":"<?=number_format($ap['grandTotal'],2)?>"}],
                        "f":[{"t":"<?=number_format($ap['vatNtax'],2)?>"}],
                        "g":[{"t":"<?=number_format($ap['total'],2)?>"}],
                        "h":[{"t":"<?=number_format($ap['sPay'],2)?>"}],
                        "i":[{"t":"<?=number_format($ap['due'],2)?>"}]
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    }
                    $grandTotal=number_format($grandTotal,2);
                    $vatNtax=number_format($vatNtax,2);
                    $total=number_format($total,2);
                    $tPay=number_format($tPay,2);
                    $tDue=number_format($tDue,2);
                ?>
            ],
            "tfoot":[{
                "a":[{"t":""}],
                "b":[{"t":"TOTAL"}],
                "c":[{"t":""}],
                "d":[{"t":""}],
                "e":[{"t":"<?=$grandTotal?>"}],
                "f":[{"t":"<?=$vatNtax?>"}],
                "g":[{"t":"<?=$total?>"}],
                "h":[{"t":"<?=$tPay?>"}],
                "i":[{"t":"<?=$tDue?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Payable"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$total?>"}]},
                        {"a":[{"t":"Paid"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tPay?>"}]},
                        {"a":[{"t":"Due"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tDue?>"}]}
                    ]
                }
            }]
        }
        <?php
        if(1==2){ ?></script><?php }
    }else{
    ?>
    {
    "status": "0",
    "htmlSetId":"salesperson_sales_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>