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
    $pur=$db->selectAll($general->table(30),$q,'sID');
    $pu=array();foreach($pur as $p){$pu[]=$p['sID'];}
    $q=array();
    $q[]='sID in('.implode(',',$pu).')';
    if(is_array($pID)){
        $q[]='pID in ('.implode(',',$pID).')';
    }else{$q[]='pID='.$pID;}
    $q[]=' bID in('.implode(',',$pbStatus).')';
    $sq='where '.implode(' and ',$q);
    $lq='';
    $lq.= ' group by bID,pID';
    $sl = 'bName,bID,bOrder,pName,sum(quantity) as quantity,count(sID) as tInvoice,sum(amount) as amount';
    if(!empty($pu)){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        $searchOrder='';
        if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
        elseif($sby=='sb_qn'){$searchOrder = ' order by quantity '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_to'){$searchOrder = ' order by amount '.$orderBy;} 
        else{$searchOrder=' order by bOrder '.$orderBy; }
        $tSale=$db->selectAll($general->table(106),$sq.$lq.$searchOrder,$sl);
    }else{$tSale=array();}


    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');
    if(!empty($tSale)){
        if(1==2){ ?><script type="text/javascript"> var d= <?php }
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
            "pdfName":"Sales Summery Item",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        <?php
                            if(is_array($pID)){
                            ?>
                            {"t":"Report Type","v":"Category (<?=$erp->categoryNameByID($pcID)?>)"},
                            <?php if(1==2){ ?> , <?php }
                            }else{
                            ?>
                            {"t":"Report Type","v":"Item (<?=$erp->productNameByID($pID)?>)"},
                            <?php
                            }
                        ?>
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}

                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"10","class":"no"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"20","class":"no"}],
                "c":[{"t":"Item","pw":"auto","class":"no"}],
                "d":[{"t":"Qnty","sby":"sb_qn","class":"amount_td","pw":"24"}],
                "e":[{"t":"Invoice","sby":"sb_in","class":"amount_td","pw":"24"}],
                "f":[{"t":"Total","sby":"sb_to","class":"amount_td","pw":"40"}]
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
                        "c":[{"t":"<?=$ap['pName']?>"}],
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
        if(1==2){ ?></script><?php }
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