<?php
    $q.= ' and cID='.$filter_sub.'  group by invoiceNumber';

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}

    if($sby=='sb_sl'){$searchOrder = ' order by sum(grandTotal) '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by sum(vat+tax) '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by sum(netAmount) '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sum(sPay) '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
    elseif($sby=='sb_ii'){$searchOrder = ' order by invoiceNumber '.$orderBy;}
    elseif($sby=='sb_id'){$searchOrder = ' order by billingDate '.$orderBy;}
    else{$searchOrder='';}
    $q.=' '.$searchOrder;
    $sl = 'bID,invoiceNumber,billingDate,cID,grandTotal,sum(vat+tax) as vatNtax,netAmount as total,sPay,(netAmount-sPay) as due';
    $tSale=$db->selectAll($general->table(30),$q,$sl);
    if(!empty($tSale)){
        $br=array();$cus=array();foreach($tSale as $a){$cus[$a['cID']]=$a['cID'];$br[$a['bID']]=$a['bID'];}
        $b=$db->selectAll($general->table(39),'where bID in('.implode(',',$br).')','bID,bName');
        $general->arrayIndexChange($b,'bID');
        $c=$erp->customerInfoByID($filter_sub);
        $bName=$b[$c['bID']]['bName'];
        $cName = $c['cCompanyName'];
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
            "pdfName":"Sales Summery Customers Sale amount",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=$bName?>"},
                        {"t":"Customer","v":"<?=$c['cCompanyName']?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Customers Sale amount"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6","class":"no"}],
                "b":[{"t":"Branch","pw":"16","class":"no"}],
                "c":[{"t":"Invoice ID","sby":"sb_ii","pw":"24","class":"no"}],
                "d":[{"t":"Invoice Date","sby":"sb_id","pw":"17","class":"no"}],
                "e":[{"t":"Customer","pw":"auto","class":"no"}],
                <?=$erp->jsonSaleSummeryCommonTH()?>
            }],
            "tbody":[
                <?php
                    $to=$erp->saleSummeryTotalArray();
                    $count=count($tSale);
                    $i=1;
                    foreach($tSale as $ap){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$b[$ap['bID']]['bName']?>"}],
                        "c":[{"t":"<?=$ap['invoiceNumber']?>"}],
                        "d":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                        "e":[{"t":"<?=$cName?>"}],
                        <?=$erp->jsonSaleSummeryCommonTD($to,$ap)?>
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
                <?=$erp->jsonSaleSummeryTotalTD($to)?>
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[<?=$erp->jsonSaleSummeryTotal($to)?>]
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