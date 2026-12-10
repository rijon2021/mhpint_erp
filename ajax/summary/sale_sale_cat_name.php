<?php
    $pcID = intval($_GET['cat']);
    $pur=$db->selectAll($general->table(30),$q,'sID');
    $pu=array();foreach($pur as $p){$pu[]=$p['sID'];}
    $lq=' and bID in('.implode(',',$pbStatus).')';
    $lq.= ' group by bID,pcID';
    $sl = 'bID,bName,bOrder,pcID,pcTitle,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pu)){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        $searchOrder='';
        if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
        elseif($sby=='sb_ca'){$searchOrder = ' order by pcTitle '.$orderBy;}
        elseif($sby=='sb_qn'){$searchOrder = ' order by quantity '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_to'){$searchOrder = ' order by amount '.$orderBy;} 
        else{$searchOrder=' order by bOrder '.$orderBy; }
        $tSale=$db->selectAll($general->table(106),'where sID in('.implode(',',$pu).") and pcID=".$pcID.$lq.$searchOrder,$sl);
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
            "divClass":"report_table col-lg-10",
            "pdfName":"Sales Summery Category",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Sales Summery"},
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
                "a":[{"t":"SL","pw":"10"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"25"}],
                "c":[{"t":"Category","sby":"sb_ca","pw":"auto","onClick":"sale_summery_report","onClickArg":"'',''"}],
                "d":[{"t":"Qnty","sby":"sb_qn","pw":"20","class":"amount_td"}],
                "e":[{"t":"Invoice","sby":"sb_in","pw":"20","class":"amount_td"}],
                "f":[{"t":"Total","sby":"sb_to","pw":"20","class":"amount_td"}]
            }],
            "tbody":[
                <?php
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
                        "c":[{"t":"<?=$ap['pcTitle']?>","onclickArg":",'<?=$ap['pcID']?>'"}],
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