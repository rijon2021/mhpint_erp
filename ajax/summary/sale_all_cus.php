<?php
    $q = ' where s.billingDate between '.$start.' and '.$en.' and s.bID in('.implode(',',$pbStatus).')';
    $lq='';
    $cc=$db->selectAll($general->table(40),'','max(ccID) as ccID');

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}

    if($sby=='sb_sl'){$searchOrder = ' order by sum(grandTotal) '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by sum(vat+tax) '.$orderBy;}
    elseif($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by sum(netAmount) '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sum(sPay) '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
    elseif($sby=='sb_ca'){$searchOrder = ' order by ccTitle '.$orderBy;}
    elseif($sby=='sb_ci'){$searchOrder = ' order by c.lCode '.$orderBy;}
    elseif($sby=='sb_cs'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
    else{$searchOrder=' order by b.bOrder '.$orderBy;}

    if($filter_sub==0){
        if($bID!=0){$q.=' and s.bID='.$bID;}
        else{
            $sdType='Summery';
        }

        $lq.=' group by s.bID,cc.ccID';
        $query='SELECT 
        sum(s.grandTotal) as grandTotal,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,sum(sPay) as sPay,b.bName,(sum(netAmount)-sum(sPay)) as due,s.bID,s.cID,s.billingDate,
        c.ccID,
        b.bOrder,cc.ccTitle 
        FROM '.$general->table(30).' s
        inner join '.$general->table(22).' c on (s.cID=c.cID)
        left join '.$general->table(39).' b on(b.bID=s.bID)
        inner join '.$general->table(40).' cc on (c.ccID=cc.ccID)
        '.$q.$lq.$searchOrder;
        $tSale=$db->fetchQuery($query);
       // $branchs=$db->selectAll($general->table(39),'','bID,bName');
        //$general->arrayIndexChange($branchs,'bID');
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
                "pdfName":"Sales Summery All Customers",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Sales Summery"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"10"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"auto"}],
                    "c":[{"t":"Category","sby":"sb_ca","pw":"20"}],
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
                            "b":[{"t":"<?=$ap['bName']?>"}],
                            "c":[{"t":"<?=$ap['ccTitle']?>","hrf":"<?=MODULE_SALES_SUMMARY.'&acc_branch='.$ap['bID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&filter_by=all_cus&custom_filter=<?=$ap['ccID']?>"}],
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
    }
    else{
        $q=array();
        $q[]='s.billingDate between '.$start.' and '.$en.' and s.bID in('.implode(',',$pbStatus).')';
        $lq='';
        if($bID!=0){
            $q[]='s.bID='.$bID;
        }
        
        if($filter_sub<=$cc[0]['ccID']){
            $q[]='cc.ccID='.$filter_sub;
        }
        $sq='where '.implode(' and ',$q);
        $query='select sum(s.grandTotal) as grandTotal,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,sum(s.sPay) as sPay,(sum(s.netAmount)-sum(s.sPay)) as due,b.bName,c.cCompanyName,c.lCode from '.$general->table(30).' s
        left join '.$general->table(22).' c on(c.cID=s.cID)
        left join '.$general->table(39).' b on(b.bID=s.bID)
        left join '.$general->table(40).' cc on(cc.ccID=c.ccID)
        '.$sq.'
         group by s.bID,s.cID'.$searchOrder;
        $tSale=$db->fetchQuery($query);
        if(!empty($tSale)){
        }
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
                "pdfName":"Sales Summery All Customers",
                "tmeta":[
                    {"title":"Sales Summery"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"All Customers Summery"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL"}],
                    "b":[{"t":"Branch","sby":"sb_br"}],
                    "c":[{"t":"Customer ID","sby":"sb_ci"}],
                    "d":[{"t":"Customer","sby":"sb_cs"}],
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
                            "b":[{"t":"<?=$ap['bName']?>"}],
                            "c":[{"t":"<?=$ap['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
                            "d":[{"t":"<?=$ap['cCompanyName']?>"}],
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
    }
?>