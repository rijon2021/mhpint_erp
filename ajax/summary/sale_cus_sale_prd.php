<?php
    $q.= ' and cID='.$filter_sub;
    $pInvoices = $db->selectAll($general->table(30),$q,'sID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['sID'];}
    $lq='';
    $lq.= ' group by bID,pID';
    $sl = 'bID,pcTitle,prdCode,pPartNo,pName,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pis)){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}

        if($sby=='sb_ct'){$searchOrder = ' order by pcTitle '.$orderBy;}
        elseif($sby=='sb_pi'){$searchOrder = ' order by prdCode '.$orderBy;}
        elseif($sby=='sb_pr'){$searchOrder = ' order by pPartNo '.$orderBy;}
        elseif($sby=='sb_im'){$searchOrder = ' order by pName '.$orderBy;}
        elseif($sby=='sb_qt'){$searchOrder = ' order by sum(quantity) '.$orderBy;}
        elseif($sby=='sb_iv'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_tl'){$searchOrder = ' order by sum(amount) '.$orderBy;}
        else{$searchOrder='';}

        $tSale=$db->selectAll($general->table(106),'where sID in('.implode(',',$pis).')'.$lq.$searchOrder,$sl);
        $general->arrayIndexChange($pInvoices,'sID');
        $branchs=$db->selectAll($general->table(39),'','bID,bName');
        $general->arrayIndexChange($branchs,'bID');
        $c=$erp->customerInfoByID($filter_sub);
        $bName=$branchs[$c['bID']]['bName'];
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
            "pdfName":"Sales Summery Customers Sale product",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=$bName?>"},
                        {"t":"Customer","v":"<?=$c['cCompanyName']?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Customers Sale product"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6","class":"no"}],
                "b":[{"t":"Branch","pw":"auto","class":"no"}],
                "c":[{"t":"Category","sby":"sb_ct","pw":"16","class":"no"}],
                "d":[{"t":"Product ID","sby":"sb_pi","pw":"16","class":"no"}],
                "e":[{"t":"Part","sby":"sb_pr","pw":"16","class":"no"}],
                "f":[{"t":"Item","sby":"sb_im","pw":"24","class":"no"}],
                "g":[{"t":"Qnty","sby":"sb_qt","class":"amount_td","pw":"20"}],
                "h":[{"t":"Invoice","sby":"sb_iv","class":"amount_td","pw":"20"}],
                "i":[{"t":"Total","sby":"sb_tl","class":"amount_td","pw":"20"}]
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
    "htmlSetId":"sale_summery_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>