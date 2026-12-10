<?php
    $q = 'where orderDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    $lq='';
    if($bID!=0){
        $q.=' and bID='.$bID;
        $sl = 'sum(payableAmount) as total,sum(purPay) as purPay,(sum(payableAmount)-sum(purPay)) as due';
    }
    else{
        $lq.= ' group by bID';
        $sl = 'sum(payableAmount) as total,sum(purPay) as purPay,(sum(payableAmount)-sum(purPay)) as due,bID';
    }
    $allPurchases=$db->selectAll($general->table(15),$q.$lq,$sl);
    if($bID==0){
        $general->arrayIndexChange($allPurchases,'bID');
        $branchs=$db->selectAll($general->table(39),'where bID in('.implode(',',$pbStatus).')','bID,bName');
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
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-6",
            "pdfName":"Purchase Summary Grand Purchase",
            "pdfPageType":"a4",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"All"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Grand Purchase"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"10"}],
                "b":[{"t":"Branch","pw":"auto"}],
                "c":[{"t":"Purchase","class":"amount_td","pw":"24"}],
                "d":[{"t":"Paid","class":"amount_td","pw":"24"}],
                "e":[{"t":"Due","class":"amount_td","pw":"24"}]
            }],
            "tbody":[
                <?php
                    $count=count($branchs);
                    $i=1;
                    $total=$purPay=$due=0;
                    foreach($branchs as $b){
                        $total+=@$allPurchases[$b['bID']]['total'];
                        $purPay+=@$allPurchases[$b['bID']]['purPay'];
                        $due+=@$allPurchases[$b['bID']]['due'];
                    ?>
                    {
                        "a":[{"t":"<?=$i?>","tb":"yes"}],
                        "b":[{"t":"<?=$b['bName']?>"}],
                        "c":[{"t":"<?=number_format(@$allPurchases[$b['bID']]['total'],2)?>","tb":"y"}],
                        "d":[{"t":"<?=number_format(@$allPurchases[$b['bID']]['purPay'],2)?>","tb":"y"}],
                        "e":[{"t":"<?=number_format(@$allPurchases[$b['bID']]['due'],2)?>","tb":"y"}]
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    }

                    $total=number_format($total,2);
                    $purPay=number_format($purPay,2);
                    $due=number_format($due,2);
                ?>
            ],
            "tfoot":[{
                "a":[{"t":""}],
                "b":[{"t":"TOTAL"}],
                "c":[{"t":"<?=$total?>"}],
                "d":[{"t":"<?=$purPay?>"}],
                "e":[{"t":"<?=$due?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"<b>Purchase</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$total?>","class":"amount_td"}]},
                        {"a":[{"t":"<b>Paid</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$purPay?>","class":"amount_td"}]},
                        {"a":[{"t":"<b>Due</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$due?>","class":"amount_td"}]}
                    ]
                }
            }]
        }
        <?php 
        if(1==2){ ?></script><?php
        }
    }
    else{
        /*
        ?>
        <div class="col-lg-5">
        <table class="table table-striped  only_show">
        <tbody>
        <tr>
        <th>SL</th>
        <th>BRANCH</th>
        <th class="amount_td">PURCHASE</th>
        <th class="amount_td">PAID</th>
        <th class="amount_td">DUE</th>
        </tr>
        <tr>
        <td>1</td>
        <td><?=$erp->branchNameByID($bID)?></td>
        <td class="amount_td"><b><?=number_format($allPurchases[0]['total'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['purPay'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['due'],2)?></b></td>
        </tr>
        <tr>
        <td>&nbsp;</td>
        <td><b>Total</b></td>
        <td class="amount_td"><b><?=number_format($allPurchases[0]['total'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['purPay'],2)?></b></td>
        <td class="amount_td"><b><?=number_format(@$allPurchases[0]['due'],2)?></b></td>
        </tr>
        </tbody>
        </table>
        </div>
        <?php
        */
        $total=number_format($allPurchases[0]['total'],2);
        $purPay=number_format(@$allPurchases[0]['purPay'],2);
        $due=number_format(@$allPurchases[0]['due'],2);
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
            "htmlSetId":"pur_summary_report",
            "tableClass":"only_show table_fixed_header",
            "divClass":"report_table col-lg-6",
            "pdfType":"cell",
            "tmeta":[
                {"title":"Purchase Summary"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=$erp->branchNameByID($bID)?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"Grand Purchase"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6"}],
                "b":[{"t":"BRANCH","pw":"15"}],
                "c":[{"t":"PURCHASE","class":"amount_td","pw":24}],
                "d":[{"t":"PAID","class":"amount_td","pw":"15"}],
                "e":[{"t":"DUE","class":"amount_td","pw":"16"}]
            }],
            "tbody":[
                {
                    "a":[{"t":"1"}],
                    "b":[{"t":"<?=$erp->branchNameByID($bID)?>"}],
                    "c":[{"t":"<?=$total?>","class":"amount_td"}],
                    "d":[{"t":"<?=$purPay?>","class":"amount_td"}],
                    "e":[{"t":"<?=$due?>","class":"amount_td"}]
                }

            ],
            "tfoot":[{
                "a":[{"t":" "}],
                "b":[{"t":"TOTAL"}],
                "c":[{"t":"<?=$total?>","class":"amount_td"}],
                "d":[{"t":"<?=$purPay?>","class":"amount_td"}],
                "e":[{"t":"<?=$due?>","class":"amount_td"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"<b>PURCHASE</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$total?>","class":"amount_td"}]},
                        {"a":[{"t":"<b>PAID</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$purPay?>","class":"amount_td"}]},
                        {"a":[{"t":"<b>DUE</b>"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$due?>","class":"amount_td"}]}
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
?>
