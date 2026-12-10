<?php
    header('Content-type: application/json');
    $pbStatus   = $db->modulePermission(91,'bID');
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    $sType= $_GET['search_type'];
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $bID    = intval($_GET['sales_branch']);
    $b=$erp->branchInfoByID($bID);
    $sale_details    = $_GET['profit_details'];
    $filter_sub     = intval($_GET['filter_sub']);

    $q = ' where billingDate between '.$start.' and '.$en;
    if($sale_details=='salse_by_cus'){$q.= ' and cID='.$filter_sub;}
    if($sale_details=='sales_persons'){$q.= ' and sRepBy='.$filter_sub;}
    if(!empty($b)){$q.= ' and bID='.$bID;}

    if($sale_details=='cat'||$sale_details=='item'||$sType=='d'){
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_pn'){$searchOrder = ' order by p.pName '.$orderBy;}
        elseif($sby=='sb_qt'){$searchOrder = ' order by sd.quantity '.$orderBy;}
        elseif($sby=='sb_cn'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by total '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by sPay '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        elseif($sby=='sb_sp'){$searchOrder = ' order by uFullName '.$orderBy;}
        else{$searchOrder=' order by b.bOrder '.$orderBy;}
        $q=array();
        $q[]='s.billingDate between '.$start.' and '.$en;

        if($sale_details=='cat'){
            $q[]='p.pcID='.intval($_GET['cat_name']);
            $sdType='Category ('.$erp->categoryNameByID(intval($_GET['cat_name'])).')';
        }
        elseif($sale_details=='item'){
            $q[]='sd.pID='.intval($_GET['c_i_code']);
            $sdType='Item ('.$erp->productNameByID(intval($_GET['c_i_code'])).')';   
        }
        elseif($sale_details=='salse_by_cus'){$q[]= 's.cID='.$filter_sub;$sdType='Customer ('.$erp->customerNameByID($filter_sub).')';}
        else if($sale_details=='sales_persons'){$q[]= 's.sRepBy='.$filter_sub;$sdType='Salesperson ('.$erp->userNameByID($filter_sub).')';}
            else{$sdType='All Customer';
        }
        if(!empty($b)){$q[]= 'b.bID='.$bID;}
        if(!empty($q)){$sq="where ".implode(' and ',$q);}
        $query="
        SELECT s.billingDate,s.invoiceNumber,
        ifnull(sum(sd.unitPrice),0) as unitPrice,
        ifnull((sum(sd.unitPrice)*sum(sd.quantity)),0) as grandTotal,
        ifnull((sum(sd.pUnitCost)*sum(sd.quantity)),0) as grandCost,
        ifnull(sum(sd.pUnitCost),0) as totalCost,
        p.pPartNo,p.pName,sd.quantity,
        s.invoiceNumber,s.billingDate,
        ifnull(((sum(sd.unitPrice)*sum(sd.quantity))-(sum(sd.pUnitCost)*sum(sd.quantity))),0) as gross,
        ifnull(((((sum(sd.unitPrice)*sum(sd.quantity))-(sum(sd.pUnitCost)*sum(sd.quantity)))/(sum(sd.pUnitCost)*sum(sd.quantity)))*100),0) as ptg,
        b.bName,b.bOrder,
        c.cCompanyName,c.lCode,
        u.uFullName
        FROM ".$general->table(31)." sd
        left join ".$general->table(8)." p on (p.pID=sd.pID)
        left join ".$general->table(30)." s on (s.sID=sd.sID)
        left join ".$general->table(39)." b on (b.bID=s.bID)
        left join ".$general->table(22)." c on (s.cID=c.cID)
        left join ".$general->table(17)." u on (u.uID=s.sRepBy)
        ".$sq.' group by s.sID,sd.pID '.$searchOrder;
        $allSales=$db->fetchQuery($query);
        if(!empty($allSales)){

            //            $general->arrayContentShow($allSales);
            $cName = $erp->customerNameByID($filter_sub);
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
                "htmlSetId":"profit_details_report",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"profit_details_report",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "divClass":"report_table",
                "pdfName":"Profit Details <?=$sdType?>",
                "tmeta":[
                    {"title":"Profit Details <?=$sdType?>"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=(!empty($b))?$b['bName']:"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"<?=$sdType?>"}
                        ]
                    }
                ],
                <?php
                    $col=1;
                ?>
                "thead":[{
                    "<?=$col++?>":[{"t":"SL","pw":"6"}],
                    "<?=$col++?>":[{"t":"Branch","sby":"sb_br","pw":"15"}],
                    "<?=$col++?>":[{"t":"Date","sby":"sb_dt","pw":"16","class":"nowrap"}],
                    "<?=$col++?>":[{"t":"Invoice ID","sby":"sb_in","pw":"20","class":"nowrap"}],
                    "<?=$col++?>":[{"t":"Customer","sby":"sb_cn","pw":"24"}],
                    "<?=$col++?>":[{"t":"Pack Size","optional":"yes","pw":"10"}],
                    "<?=$col++?>":[{"t":"Item","sby":"sb_pn","pw":"auto"}],
                    "<?=$col++?>":[{"t":"Qnty","sby":"sb_qt","pw":"12","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"U.Price","sby":"sb_sl","pw":"20","class":"amount_td nowrap"}],
                    "<?=$col++?>":[{"t":"Sales","sby":"sb_sl","pw":"20","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"Cost","sby":"sb_cs","pw":"20","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"T.Cost","sby":"sb_cs","pw":"20","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"Gross","sby":"sb_gr","pw":"20","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"Ptg","sby":"sb_pt","pw":"15","class":"amount_td"}],

                    "<?=$col++?>":[{"t":"Salesperson","sby":"sb_sp","pw":"21"}]
                }],
                "tbody":[
                    <?php
                        $to=$erp->profitSummeryTotalArray();
                        $count=count($allSales);
                        $tQty=0;
                        $i=1;
                        $general->arrayTabRemove($allSales);
                        foreach($allSales as $ap){
                            $tQty+=$ap['quantity'];
                            $col=1;
                            $to['cost']+=$ap['grandCost'];$to['grandTotal']+=$ap['grandTotal'];
                        ?>
                        {
                            "<?=$col++?>":[{"t":"<?=$i?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['bName']?>"}],
                            "<?=$col++?>":[{"t":"<?=$general->make_date($ap['billingDate'])?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['invoiceNumber']?>","hrf":"<?=MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']?>","trg":"b"}],
                            "<?=$col++?>":[{"t":"<?=$ap['cCompanyName']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
                            "<?=$col++?>":[{"t":"<?=$ap['pPartNo']?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['pName']?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['quantity']?>"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['unitPrice'],2)?>"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['grandTotal'],2)?>"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['totalCost'],2)?>"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['grandCost'],2)?>"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['gross'],2)?>","class":"<?php if($ap['gross']<0){echo 'red';} ?>" }],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['ptg'],2)?>%","class":"<?php if($ap['gross']<0){echo 'red';} ?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['uFullName']?>"}]
                        }
                        <?php
                            if($i<$count){echo ',';}
                            $i++;
                        }
                        $col=1;
                        $to['gross']=$to['grandTotal']-$to['cost'];
                    ?>
                ],
                "tfoot":[{
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"TOTAL"}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"<?=$tQty?>"}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"<?=number_format($to['grandTotal'],2)?>"}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"<?=number_format($to['cost'],2)?>"}],
                    "<?=$col++?>":[{"t":"<?=number_format($to['gross'],2)?>"}],
                    "<?=$col++?>":[{"t":"<?=number_format($erp->profitPTGCalculate($to['cost'],$to['gross']),2)?>%"}],
                    "<?=$col++?>":[{"t":""}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[<?=$erp->jsonProfitSummeryTotal($to,'','d')?>]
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
        "htmlSetId":"profit_details_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }
    else{
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_cn'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by total '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by sPay '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by totalCost '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        elseif($sby=='sb_sp'){$searchOrder = ' order by uFullName '.$orderBy;}
        elseif($sby=='sb_vt'){$searchOrder = ' order by vatNtax '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by netAmount '.$orderBy;}
        else{$searchOrder=' order by b.bOrder '.$orderBy;}
        $q=array();
        $q[]='s.billingDate between '.$start.' and '.$en;
        if($sale_details=='salse_by_cus'){$q[]= 's.cID='.$filter_sub;$sdType='Customer ('.$erp->customerNameByID($filter_sub).')';}
        else if($sale_details=='sales_persons'){$q[]= 's.sRepBy='.$filter_sub;$sdType='Salesperson ('.$erp->userNameByID($filter_sub).')';}
            else{$sdType='All Customer';}
        $q[]='s.bID in('.implode(',',$pbStatus).')';
        if(!empty($b)){$q[]= 's.bID='.$bID;}
        if(!empty($q)){$sq="where ".implode(' and ',$q);}
        $query="
        SELECT s.billingDate,s.invoiceNumber,s.netAmount as total,s.sPay,s.totalCost,
        s.grandTotal,
        sum(s.vat+s.tax) as vatNtax,
        IFNULL((s.netAmount-s.sPay),0) as due,
        IFNULL((s.netAmount-s.totalCost),0) as gross,
        IFNULL((((s.netAmount-s.totalCost)/s.totalCost)*100),0) as ptg,
        b.bName,b.bOrder,
        c.cCompanyName,c.lCode,
        u.uFullName
        FROM ".$general->table(30)." s
        left join ".$general->table(39)." b on (b.bID=s.bID)
        left join ".$general->table(22)." c on (s.cID=c.cID)
        left join ".$general->table(17)." u on (u.uID=s.sRepBy)
        ".$sq.' group by s.invoiceNumber'.$searchOrder;
        $allSales=$db->fetchQuery($query);

        if(!empty($allSales)){
            //            $general->arrayContentShow($allSales);
            $cName = $erp->customerNameByID($filter_sub);
            if(1==2){ ?><script type="text/javascript"> var d=<?php }
            ?>
            {
                "status":1,
                "message":"",
                "fixedHeader":"",
                "upMainJson":"Yes",
                "htmlSetId":"profit_details_report",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"profit_details_report",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "divClass":"report_table",
                "pdfName":"Profit Details <?=$sdType?>",
                "tmeta":[
                    {"title":"Profit Details"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=(!empty($b))?$b['bName']:"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"<?=$sdType?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"15"}],
                    "c":[{"t":"Date","sby":"sb_dt","pw":"16","class":"nowrap"}],
                    "d":[{"t":"Invoice ID","sby":"sb_in","pw":"24","class":"nowrap"}],
                    "e":[{"t":"Customer","sby":"sb_cn","pw":"auto"}],
                    <?=$erp->jsonProfitDetailsCommonTH(',')?>
                    "f":[{"t":"Salesperson","sby":"sb_sp","pw":"24"}]
                }],
                "tbody":[
                    <?php
                        $to=$erp->profitSummeryTotalArray();
                        $count=count($allSales);
                        $i=1;
                        $general->arrayTabRemove($allSales);
                        foreach($allSales as $ap){
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$ap['bName']?>"}],
                            "c":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                            "d":[{"t":"<?=$ap['invoiceNumber']?>","hrf":"<?=MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']?>","trg":"b"}],
                            "e":[{"t":"<?=$ap['cCompanyName']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
                            <?=$erp->jsonProfitDetailsCommonTD($to,$ap,',')?>
                            "f":[{"t":"<?=$ap['uFullName']?>"}]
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
                    <?=$erp->jsonProfitDetailsTotalTD($to,',')?>
                    "f":[{"t":""}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[<?=$erp->jsonProfitDetailsTotal($to)?>]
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
        "htmlSetId":"profit_details_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }
?>