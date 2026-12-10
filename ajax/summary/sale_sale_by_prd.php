<?php
    $q.=' and sRepBy='.$filter_sub.' and bID in('.implode(',',$pbStatus).')';
    $pInvoices = $db->selectAll($general->table(30),$q,'sID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['sID'];}
    //$q='where sID in('.implode(',',$pis).')';
    $lq='';
    $lq.= ' group by bID,pID';
    $sl = 'bID,pcTitle,prdCode,pPartNo,pName,bName,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pis)){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        $searchOrder='';
        if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
        elseif($sby=='sb_ca'){$searchOrder = ' order by pcTitle '.$orderBy;}
        elseif($sby=='sb_pr'){$searchOrder = ' order by prdCode '.$orderBy;}
        elseif($sby=='sb_pa'){$searchOrder = ' order by pPartNo '.$orderBy;}
        elseif($sby=='sb_it'){$searchOrder = ' order by pName '.$orderBy;}
        elseif($sby=='sb_qn'){$searchOrder = ' order by quantity '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_to'){$searchOrder = ' order by amount '.$orderBy;}
        
        $tSale=$db->selectAll($general->table(106),'where sID in('.implode(',',$pis).')'.$lq.$searchOrder,$sl);
        $general->arrayIndexChange($pInvoices,'sID');
    }else{$tSale=array();}
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');  
    if(!empty($tSale)){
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
            "pdfName":"Sales Summery All Salespersons (Sale Product)",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All Salespersons (Sale Product)"},
                        {"t":"Salesperson","v":"<?=$erp->userNameByID($filter_sub)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6","class":"no"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"auto","class":"no"}],
                "c":[{"t":"Category","sby":"sb_ca","pw":"20","class":"no"}],
                "d":[{"t":"Product ID","sby":"sb_pr","pw":"20","class":"no"}],
                "e":[{"t":"Part","pw":"20","sby":"sb_pa","class":"no"}],
                "f":[{"t":"Item","pw":"20","sby":"sb_it","class":"no"}],
                "g":[{"t":"Qnty","class":"amount_td","sby":"sb_qn","pw":"20"}],
                "h":[{"t":"Invoice","class":"amount_td","sby":"sb_in","pw":"20"}],
                "i":[{"t":"Total","class":"amount_td","sby":"sb_to","pw":"20"}]
            }],
            "tbody":[
                <?php
                    $to=$erp->saleSummeryTotalArray();
                    $count=count($tSale);
                    $i=1;
                    $total=0;
                    $tQty=0;
                    $tInv=0;
                    foreach($tSale as $ap){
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
                "g":[{"t":"<?=$tQty?>","class":"amount_td"}],
                "h":[{"t":"<?=$tInv?>","class":"amount_td"}],
                "i":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]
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
                        {"a":[{"t":"Totle"}],"b":[{"t":"&#58"}],"c":[{"t":"<b><?=number_format($total,2)?></b>","class":"amount_td"}]}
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
    "htmlSetId":"sale_summery_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
    ?>