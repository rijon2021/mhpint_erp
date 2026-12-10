<?php
    $pcID = intval($_GET['pur_cat_name']);
    $q = 'where orderDate between '.$start.' and '.$en;
    if($bID!=0){$q.=' and bID='.$bID;}
    $pur=$db->selectAll($general->table(15),$q,'purID');
    $pu=array();foreach($pur as $p){$pu[]=$p['purID'];}
    $lq='';
    $lq.= ' group by bID,pcID';
    $sl = 'bID,pcTitle,sum(invoiceQuantity) as quantity,count(purID) as tInvoice,sum(amount) as amount';
    if(!empty($pu)){
        $allPurchases=$db->selectAll($general->table(105),'where purID in('.implode(',',$pu).") and pcID=".$pcID.$lq,$sl);
    }else{$allPurchases=array();}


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
            "pdfName":"Purchase Summary Category",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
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
                "a":[{"t":"SL","pw":"10","class":"no"}],
                "b":[{"t":"Branch","pw":"20","class":"no"}],
                "c":[{"t":"Category","pw":"auto","class":"no"}],
                "d":[{"t":"Qnty","class":"amount_td","pw":"24"}],
                "e":[{"t":"Invoice","class":"amount_td","pw":"24"}],
                "f":[{"t":"Total","class":"amount_td","pw":"40"}]
            }],
            "tbody":[
                <?php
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
                "d":[{"t":"<?=$tQty?>","class":"amount_td"}],
                "e":[{"t":"<?=$tInv?>","class":"amount_td"}],
                "f":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Qnty"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=$tQty?></b>","class":"amount_td"}]},
                        {"a":[{"t":"Invoice"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=$tInv?></b>","class":"amount_td"}]},
                        {"a":[{"t":"Total"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=number_format($total,2)?></b>","class":"amount_td"}]}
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