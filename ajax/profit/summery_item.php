<?php
    if(isset($_GET['items'])){
        $pcID=intval($_GET['items']);
        if($pcID!=0){
            $pIDs=$db->selectAll($general->table(8),'where pcID='.$pcID,'pID');
            if(empty($pIDs)){$pID=0;}else{
                $pID=array();
                foreach($pIDs as $p){
                    $pID[]=$p['pID'];
                }
            }
        }else{$pID=0;}
    }
    else{$pID = intval($_GET['c_i_code']);}
    if($pID!=0){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='desc';}

        if($sby=='sb_br'){$searchOrder = ' order by sd.bName '.$orderBy;}
        elseif($sby=='sb_it'){$searchOrder = ' order by pName '.$orderBy;}
        elseif($sby=='sb_qt'){$searchOrder = ' order by quantity '.$orderBy;}
        elseif($sby=='sb_iv'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by SUM(sd.amount) '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by SUM(sd.cost) '.$orderBy;}
        elseif($sby=='sb_gs'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pg'){$searchOrder = ' order by ptg '.$orderBy;}
        else{$searchOrder='';}

        $q=array();
        if($bID!=0){$q[]=' sd.bID='.$bID;}
        $q[]='s.billingDate between '.$start.' and '.$en;
        if(is_array($pID)){
            $q[]='sd.pID in ('.implode(',',$pID).')';
        }else{$q[]='sd.pID='.$pID;}
        $sq='where '.implode(' and ',$q);
        $query='
        SELECT
        sd.bName,
        sd.pName,
        SUM(sd.amount) as netAmount,
        SUM(sd.quantity) AS quantity,
        COUNT(s.invoiceNumber) AS tInvoice,
        SUM(sd.cost) AS totalCost,
        (SUM(sd.amount)- SUM(sd.cost)) AS gross,
        (((SUM(sd.amount)- SUM(sd.cost))/SUM(sd.cost))*100) AS ptg
        FROM '.$general->table(106).' sd
        LEFT JOIN '.$general->table(30).' s ON(s.sID=sd.sID)
        '.$sq.'
        GROUP BY sd.bID,sd.pID'.$searchOrder;
        $allSales=$db->fetchQuery($query);
        //        $general->arrayContentShow($allSales);
        if(!empty($allSales)){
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
                "htmlSetId":"profit_summery_report",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"profit_summery_report",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "divClass":"report_table",
                "pdfName":"Profit Summery<?php  if(is_array($pID)){echo "Category (".$erp->categoryNameByID($pcID).")"; }else{echo "Item (".$erp->productNameByID($pID).")"; }?>",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Profit Summery"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            <?php
                                if(is_array($pID)){
                                ?>
                                {"t":"Report Type","v":"Category (<?=$erp->categoryNameByID($pcID)?>)"}
                                <?php if(1==2){ ?> , <?php }
                                }else{
                                ?>
                                {"t":"Report Type","v":"Item (<?=$erp->productNameByID($pID)?>)"}
                                <?php
                                }
                            ?>
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"10"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                    "c":[{"t":"Item","pw":"auto" ,"sby":"sb_it"}],
                    "d":[{"t":"Qnty","sby":"sb_qt","pw":"15"}],
                    "e":[{"t":"Invoice","sby":"sb_iv","pw":"10","class":"amount_td"}],
                    "f":[{"t":"Sales","sby":"sb_sl","pw":"20","class":"amount_td"}],
                    "g":[{"t":"Cost","sby":"sb_cs","pw":"20","class":"amount_td"}],
                    "h":[{"t":"Gross","sby":"sb_gs","pw":"20","class":"amount_td"}],
                    "i":[{"t":"Ptg","sby":"sb_pg","pw":"15","class":"amount_td"}]
                }],
                "tbody":[
                    <?php
                        $count=count($allSales);
                        $i=1;
                        $tGross=0;
                        $tCost=0;
                        $total=0;
                        $tQty=0;
                        $tInv=0;
                        foreach($allSales as $ap){
                            $total+=$ap['netAmount'];
                            $tGross+=$ap['gross'];
                            $tCost+=$ap['totalCost'];
                            $tQty+=$ap['quantity'];
                            $tInv+=$ap['tInvoice'];
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$ap['bName']?>"}],
                            "c":[{"t":"<?=$ap['pName']?>"}],
                            "d":[{"t":"<?=$ap['quantity']?>"}],
                            "e":[{"t":"<?=$ap['tInvoice']?>"}],
                            "f":[{"t":"<?=number_format($ap['netAmount'],2)?>"}],
                            "g":[{"t":"<?=number_format($ap['totalCost'],2)?>"}],
                            "h":[{"t":"<?=number_format($ap['gross'],2)?>"}],
                            "i":[{"t":"<?=number_format($ap['ptg'],2)?>%"}]
                        }
                        <?php
                            if($i<$count){echo ',';}
                            $i++;
                        }
                    ?>
                ],
                "tfoot":[
                    {
                        "a":[{"t":""}],
                        "b":[{"t":"TOTAL"}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=$tQty?>"}],
                        "e":[{"t":"<?=$tInv?>"}],
                        "f":[{"t":"<?=number_format($total,2)?>"}],
                        "g":[{"t":"<?=number_format($tCost,2)?>"}],
                        "h":[{"t":"<?=number_format($tGross,2)?>"}],
                        "i":[{"t":"<?=number_format($erp->profitPTGCalculate($tCost,$tGross),2)?>%"}]
                    }
                ],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[
                            {"a":[{"t":"Total"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]},
                            {"a":[{"t":"Cost"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($tCost,2)?>","class":"amount_td"}]},
                            {"a":[{"t":"Gross"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($tGross,2)?>","class":"amount_td"}]},
                            {"a":[{"t":"Ptg"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($erp->profitPTGCalculate($tCost,$tGross),2)?>%","class":"amount_td"}]}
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
        "htmlSetId":"profit_summery_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }else{

    ?>
    {
    "status": "0",
    "htmlSetId":"profit_summery_report",
    "message": [{"m":"Invalid Product"}]
    }
    <?php
    }
?>