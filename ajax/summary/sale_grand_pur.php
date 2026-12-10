<?php
    $q = 'where billingDate between '.$start.' and '.$en.' and s.bID in('.implode(',',$pbStatus).')';
    $lq='';
    if($bID!=0){

        $q.=' and s.bID='.$bID;
        $sl = 'b.bName,sum(s.grandTotal) as grandTotal,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,sum(s.sPay) as sPay,(sum(s.netAmount)-sum(s.sPay)) as due';
    }
    else{
        $lq.= ' group by s.bID';
        $sl = 'b.bName,sum(s.grandTotal) as grandTotal,sum(s.vat+s.tax) as vatNtax,sum(s.netAmount) as total,s.bID, sum(s.sPay) as sPay,(sum(s.netAmount)-sum(s.sPay)) as due';
    }     
    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';} 
    if($sby=='sb_sl'){$searchOrder = ' order by sum(s.grandTotal) '.$orderBy;}
    elseif($sby=='sb_vt'){$searchOrder = ' order by sum(s.vat+tax) '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by sum(s.netAmount) '.$orderBy;}
    elseif($sby=='sb_pd'){$searchOrder = ' order by sum(s.sPay) '.$orderBy;}
    elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
    elseif($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    else{$searchOrder=' order by b.bOrder '.$orderBy;}
    
    $query='
    select
    b.bOrder,'.$sl.'
    from '.$general->table(30).' s
    left join '.$general->table(39).' b on(b.bID=s.bID)
    '.$q.$lq.$searchOrder;
    $tSale=$db->fetchQuery($query);

   // $tSale=$db->selectAll($general->table(30),$q.$lq.$searchOrder,$sl);
    if($bID==0){
        $general->arrayIndexChange($tSale,'bID');
        //$q='where bID in ('.implode(',',$pbStatus).')';
        //  $branchs=$db->selectAll($general->table(39),$q,'bID,bName');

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
                "divClass":"report_table col-lg-6",
                "pdfName":"Sales Summery Grand Total",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Sales Summery"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"All"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"Grand Total"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Branch","sby":"sb_br","pw":"auto"}],
                    <?=$erp->jsonSaleSummeryCommonTH()?>
                }],
                "tbody":[
                    <?php
                        $to=$erp->saleSummeryTotalArray();
                        $count=count($tSale);
                        $i=1;
                        foreach($tSale as $b){
                            $tAp=array(
                                'grandTotal'=> @$tSale[$b['bID']]['grandTotal'],
                                'vatNtax'   => @$tSale[$b['bID']]['vatNtax'],
                                'total'     => @$tSale[$b['bID']]['total'],
                                'sPay'      => @$tSale[$b['bID']]['sPay'],
                                'due'       => @$tSale[$b['bID']]['due']
                            );
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$b['bName']?>","hrf":"<?=MODULE_SALES_SUMMARY.'&acc_branch='.$b['bID']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&filter_by=all_cus"}],
                            <?=$erp->jsonSaleSummeryCommonTD($to,$tAp)?>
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

        /*  ?>
        <div class="col-lg-4 report_table">
        <table class="only_show table_fixed_header">
        <thead>
        <tr>
        <th>SL</th>
        <th>BRANCH</th>
        <th class="amount_td">SALES</th>
        <th class="amount_td">VAT & TAX</th>
        <th class="amount_td">PAYABLE</th>
        <th class="amount_td">PAID</th>
        <th class="amount_td">DUE</th>
        </tr>
        </thead>
        <tbody>
        <tr>
        <td>1</td>
        <td><?=$erp->branchNameByID($bID)?></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['grandTotal'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['vatNtax'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['total'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['sPay'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['due'],2)?></b></td>
        </tr>
        </tbody>
        <tfoot>
        <tr>
        <td>&nbsp;</td>
        <td><b>Total</b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['grandTotal'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['vatNtax'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['total'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['sPay'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['due'],2)?></b></td>
        </tr>
        </tfoot>
        </table>
        </div>|
        <table class="table table-striped">
        <tr><td><b>SALES</b></td>       <td class="amount_td"><b><?=number_format(@$allPurchases[0]['grandTotal'],2)?></b></td></tr>
        <tr><td><b>VAT & TAX</b></td>   <td class="amount_td"><b><?=number_format(@$allPurchases[0]['vatNtax'],2)?></b></td></tr>
        <tr><td><b>PAYABLE</b></td>     <td class="amount_td"><b><?=number_format(@$allPurchases[0]['sPay'],2)?></b></td></tr>
        <tr><td><b>PAID</b></td>        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['sPay'],2)?></b></td></tr>
        <tr><td><b>DUE</b></td>         <td class="amount_td"><b><?=number_format(@$allPurchases[0]['due'],2)?></b></td></tr>
        </table>
        <?php
        */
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
                "divClass":"report_table col-lg-6",
                "pdfName":"Sales Summery Grand Total",
                "tmeta":[
                    {"title":"Sales Summery"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=$erp->branchNameByID($bID)?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"Grand Total"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL"}],
                    "b":[{"t":"Branch"}],
                    <?=$erp->jsonSaleSummeryCommonTH()?>
                }],
                "tbody":[
                    <?php
                        $to=$erp->saleSummeryTotalArray();
                        $i=1;
                        $tAp=array(
                            'grandTotal'=> @$tSale[0]['grandTotal'],
                            'vatNtax'   => @$tSale[0]['vatNtax'],
                            'total'     => @$tSale[0]['total'],
                            'sPay'      => @$tSale[0]['sPay'],
                            'due'       => @$tSale[0]['due']
                        );
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$erp->branchNameByID($bID)?>","hrf":"<?=MODULE_SALES_SUMMARY.'&acc_branch='.$bID?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&filter_by=all_cus"}],
                        <?=$erp->jsonSaleSummeryCommonTD($to,$tAp)?>
                    }

                ],
                "tfoot":[{
                    "a":[{"t":"&nbsp;"}],
                    "b":[{"t":"<b>TOTAL</b>"}],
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