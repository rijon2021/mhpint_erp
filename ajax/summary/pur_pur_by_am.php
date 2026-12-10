<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$q.=' and bID='.$bID;}
    $uID = intval($_GET['filter_sub']);
    $q.= ' and createdBy='.$uID;
    $pInvoices = $db->selectAll($general->table(15),$q,'purID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['purID'];}
    $lq='';
    //    $lq.= ' group by pID';
    $sl = 'bID,invoiceNumber,supInvNo,orderDate,supID,payableAmount as total,purPay,(payableAmount-purPay) as due,createdBy as uID';
    if(!empty($pis)){
        $allPurchases=$db->selectAll($general->table(15),$q.$lq,$sl);
        $general->arrayIndexChange($pInvoices,'purID');
    }else{$allPurchases=array();}
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');
    $s=array();
    $pu=array();
    if(!empty($allPurchases)){
        foreach($allPurchases as $ap){
            $s[]=$ap['supID'];
            $pu[]=$ap['uID'];
        }
        $sup=$db->selectAll($general->table(6),'where supID in('.implode(',',$s).')');
        $general->arrayIndexChange($sup,'supID');
        $u=$db->selectAll($general->table(17),'where uID in('.implode(',',$pu).')');
        $general->arrayIndexChange($u,'uID');
    }  
    if(!empty($allPurchases)){
        if(1==2){ ?><script type="text/javascript">var d=<?php }
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-10",
            "pdfName":"Purchase Summary Purchase By (Purchase Amount)",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Purchase By (Purchase Amount)"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"Branch","pw":"15"}],
                "g":[{"t":"Sup Invoice ID","pw":"10"}],
                "c":[{"t":"Invoice ID","sby":"sb_in","pw":"24"}],
                "d":[{"t":"Invoice Date","sby":"sb_dt","pw":"24"}],
                "e":[{"t":"Customer","pw":"20"}],
                <?=$erp->jsonPurchaseSummeryCommonTH(',')?>
                "f":[{"t":"Purchase By","pw":"24"}]
            }],
            "tbody":[
                <?php
                    $to=$erp->purchaseSummeryTotalArray();
                    $count=count($allPurchases);
                    $i=1;
                    foreach($allPurchases as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                        "g":[{"t":"<?=$ap['supInvNo']?>"}],
                        "c":[{"t":"<?=$ap['invoiceNumber']?>"}],
                        "d":[{"t":"<?=$general->make_date($ap['orderDate'],'d')?>"}],
                        "e":[{"t":"<?=$sup[$ap['supID']]['supCompanyName']?>"}],
                        <?=$erp->jsonPurchaseSummeryCommonTD($to,$ap,',')?>
                        "f":[{"t":"<?=$u[$ap['uID']]['uFullName']?>"}]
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
                "g":[{"t":""}],
                "c":[{"t":""}],
                "d":[{"t":""}],
                "e":[{"t":""}],
                <?=$erp->jsonPurchaseSummeryTotalTD($to,',')?>
                "f":[{"t":""}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[<?=$erp->jsonPurchaseSummeryTotal($to)?>]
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
    "htmlSetId":"pur_summary_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>