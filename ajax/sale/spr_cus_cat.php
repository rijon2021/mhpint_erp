<?php
    $pcID = intval($_GET['cat']);
    $q[]='s.billingDate between '.$start.' and '.$en.' and s.sRepBy='.UID;
    $sq="where ".implode(' and ',$q);
    $pur = $db->selectAll($general->table(30).' s ',$sq,'sID');
    $pu=array();foreach($pur as $p){$pu[]=$p['sID'];}
    $lq='';
    $lq.= ' group by bID,pcID';
    $sl = 'bID,pcTitle,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pu)){
        $allPurchases=$db->selectAll($general->table(106),'where sID in('.implode(',',$pu).") and pcID=".$pcID.$lq,$sl);
    }else{$allPurchases=array();}

    if(!empty($allPurchases)){
        $branchs=$db->selectAll($general->table(39),'','bID,bName');
        $general->arrayIndexChange($branchs,'bID');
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
            "pdfName":"Salesperson Sales Report Category",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Salesperson Sale Report"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Category (<?=$erp->categoryNameByID($pcID)?>)"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "c":[{"t":"Category","pw":"auto"}],
                "d":[{"t":"Qnty","class":"amount_td","pw":"20"}],
                "e":[{"t":"Invoice","class":"amount_td","pw":"20"}],
                "f":[{"t":"Total","class":"amount_td","pw":"20"}]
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
                        "d":[{"t":"<?=$ap['quantity']?>"}],
                        "e":[{"t":"<?=$ap['tInvoice']?>"}],
                        "f":[{"t":"<?=number_format($ap['amount'],2)?>"}]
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
                "d":[{"t":"<?=$tQty?>"}],
                "e":[{"t":"<?=$tInv?>"}],
                "f":[{"t":"<?=number_format($total,2)?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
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