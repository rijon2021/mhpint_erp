<?php
    $q='';  
    if($bID!=0){$q.=' and s.bID='.$bID;}
    if($profit_summery=='cat'){
        $q.=' and sd.pcID='.intval($_GET['cat']);
        $sdType='Category ('.$erp->categoryNameByID(intval($_GET['cat'])).')';
    }else{
        if($filter_sub==1){
            $sdType='All Category (Summary)';
        }
        else{
            $sdType='All Category (Details)';
        }              
    }
    if($filter_sub!=1 && $profit_summery!=='cat'){

        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='desc';}

        if($sby=='sb_br'){$searchOrder = ' order by sd.bName '.$orderBy;}
        elseif($sby=='sb_qt'){$searchOrder = ' order by quantity '.$orderBy;}
        elseif($sby=='sb_iv'){$searchOrder = ' order by tInvoice '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by SUM(sd.amount) '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by SUM(sd.cost) '.$orderBy;}
        elseif($sby=='sb_gs'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pg'){$searchOrder = ' order by ptg '.$orderBy;}
        else{$searchOrder='';}      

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
        where s.billingDate between '.$start.' and '.$en.$q;
        $query.=' GROUP BY sd.bID,sd.pID'.$searchOrder;
        
        $allSales=$db->fetchQuery($query);
        if(!empty($allSales)){
            $jsArray=array(
                'status'=>1,
                'message'=>'',
                'fixedHeader'=>'',
                'upMainJson'=>'Yes',
                'htmlSetId'=>'profit_summery_report',
                'tableClass'=>'only_show table_fixed_header',
                'sortingFunction'=>'profit_summery_report',
                'cSby'=>$sby,
                'cOrd'=>$ord,
                'divClass'=>'report_table',
                'pdfName'=>'Profit Summery All Category Details',
                'pdfPageType'=>'a4'
            );
            $jsArray['tmeta'][0]=array('title'=>'Profit Summery');
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):"All");
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Range','v'=>$general->make_date($start) .' to '.$general->make_date($en));

            $col=1;
            $jsArray['thead'][0][$col++][]=array('t'=>'SL'         ,'pw'=>6);
            $jsArray['thead'][0][$col++][]=array('t'=>'Branch'       ,'pw'=>20   ,'sby'=>'sb_br');
            $jsArray['thead'][0][$col++][]=array('t'=>'Item' ,'pw'=>'auto');
            $jsArray['thead'][0][$col++][]=array('t'=>'Qnty'     ,'pw'=>15   ,'sby'=>'sb_qt');
            $jsArray['thead'][0][$col++][]=array('t'=>'Invoice'    ,'pw'=>10   ,'class'=>'amount_td'     ,'sby'=>'sb_iv');
            $jsArray['thead'][0][$col++][]=array('t'=>'Sales' ,'sby'=>'sb_sl'   ,'pw'=>20   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Cost' ,'sby'=>'sb_cs'   ,'pw'=>20   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Gross' ,'sby'=>'sb_gs'   ,'pw'=>20   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Ptg' ,'sby'=>'sb_pg'   ,'pw'=>15   ,'class'=>'amount_td');

            $i=1;
                $j=0;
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
                $col=1;
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['bName']);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$general->content_show($ap['pName']));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['quantity']);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['tInvoice']);
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['netAmount'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['totalCost'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['gross'],2));
                    $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['ptg'],2).'%');
                    $j++;
                    $i++;
            }
            
                $col=1;
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
                $jsArray['tfoot'][0][$col++][]=array('t'=>'');
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tQty);
                $jsArray['tfoot'][0][$col++][]=array('t'=>$tInv);
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($total,2));
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tCost,2));
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tGross,2));
                $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($erp->profitPTGCalculate($tCost,$tGross),2).'%');

                $jsArray['total'][0]['type']='table';
                $jsArray['total'][0]['table']=array(
                    'status'=>1,
                    'tableClass'=>'table top_right',
                    'htmlSetId'=>'f_total',
                );
                $i=0;
                $col=1;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($total,2),'class'=>'amount_td');
                $i++;
                $col=1;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Cost');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tCost,2),'class'=>'amount_td');
                $i++;
                $col=1;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Gross');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tGross,2),'class'=>'amount_td');
                $i++;
                $col=1;
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Ptg');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
                $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($erp->profitPTGCalculate($tCost,$tGross),2).'%','class'=>'amount_td');
            /*    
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
                "pdfName":"Profit Summery All Category Details",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Profit Summery"},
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
                    "b":[{"t":"Branch","sby":"sb_br","pw":"20"}],
                    "c":[{"t":"Item","pw":"auto"}],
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
            
            */
            echo json_encode($jsArray); 
//            }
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

    }
    else{
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by sd.bName '.$orderBy;}
        elseif($sby=='sb_ct'){$searchOrder = ' order by sd.pcTitle '.$orderBy;}
        elseif($sby=='sb_qt'){$searchOrder = ' order by SUM(sd.quantity) '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by COUNT(s.invoiceNumber) '.$orderBy;}
        elseif($sby=='sb_sl'){$searchOrder = ' order by SUM(sd.amount) '.$orderBy;}
        elseif($sby=='sb_cs'){$searchOrder = ' order by SUM(sd.totalCost) '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by gross '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by ptg '.$orderBy;}
        else{$searchOrder='order by sd.bOrder '.$orderBy;}
        /*$sOrder=array(
        'sb_br'=>'sd.bName',
        'sb_ct'=>'sd.pcTitle',
        'sb_sl'=>'SUM(sd.amount)',
        'sb_vt'=>'sum(s.vat+s.tax)',
        'sb_pb'=>'sum(s.netAmount)',
        'sb_pd'=>'sum(s.sPay)',
        'sb_du'=>'due',
        'sb_cs'=>'sum(s.totalCost)',
        'sb_gr'=>'gross',
        'sb_pt'=>'ptg',
        );
        $searchOrder=$general->searchOrder($sby,$ord,$sOrder);*/
        $query='
        SELECT
        sd.bName,sd.bID,sd.bOrder,
        p.brID,p.pcID,sd.pcTitle,
        SUM(sd.amount) as netAmount,
        SUM(sd.quantity) AS quantity,
        COUNT(s.invoiceNumber) AS tInvoice,
        SUM(sd.cost) AS totalCost,
        (SUM(sd.amount)- SUM(sd.cost)) AS gross,
        (((SUM(sd.amount)- SUM(sd.cost))/SUM(sd.cost))*100) AS ptg
        FROM '.$general->table(106).' sd
        LEFT JOIN '.$general->table(30).' s ON(s.sID=sd.sID)
        left join '.$general->table(8).' p on(p.pID=sd.pID)
        where s.billingDate between '.$start.' and '.$en.$q;
/*        if($filter_sub==1){
            $query.=' GROUP BY sd.pcID '.$searchOrder;
        }
        else{ */
            $query.=' GROUP BY sd.bID,sd.pcID '.$searchOrder;
     /*   }     */
        $allSales=$db->fetchQuery($query);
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
                "pdfName":"Profit Summery <?=$sdType?>",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Profit Summery"},
                    {
                        "info":
                        [
                            {"t":"Report Type","v":"<?=$sdType?>"},
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"7"}],
                    <?php /*if($filter_sub==2){ */?>"b":[{"t":"Branch","sby":"sb_br","pw":"20"}], <?php /*; }*/ ?>
                    "c":[{"t":"Category","sby":"sb_ct","pw":"auto","onClick":"profit_summery_report","onClickArg":"'',''"}],
                    "d":[{"t":"Qnty","sby":"sb_qt","class":"amount_td","pw":"20"}],
                    "e":[{"t":"Invoice","sby":"sb_in","class":"amount_td","pw":"20"}],
                    "f":[{"t":"Sales","sby":"sb_sl","class":"amount_td","pw":"20"}],
                    "g":[{"t":"Cost","sby":"sb_cs","class":"amount_td","pw":"20"}],
                    "h":[{"t":"Gross","sby":"sb_gr","class":"amount_td","pw":"20"}],
                    "i":[{"t":"Ptg","sby":"sb_pt","class":"amount_td","pw":"20"}]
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
                            $gross  =$ap['netAmount']-$ap['totalCost'];
                            $ptg    =$erp->profitPTGCalculate($ap['totalCost'],$gross);
                            $total  +=$ap['netAmount'];
                            $tGross +=$gross;
                            $tCost  +=$ap['totalCost'];
                            $tQty   +=$ap['quantity'];
                            $tInv   +=$ap['tInvoice'];
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            <?php /*if($filter_sub==2){*/ ?> "b":[{"t":"<?=$ap["bName"]?>"}],<?php /*;}*/ ?>
                            "c":[{"t":"<?=$ap['pcTitle']?>","onclickArg":",'<?=$ap['pcID']?>','<?=$ap['bID']?>'"}],
                            "d":[{"t":"<?=$ap['quantity']?>"}],
                            "e":[{"t":"<?=$ap['tInvoice']?>"}],
                            "f":[{"t":"<?=number_format($ap['netAmount'],2)?>"}],
                            "g":[{"t":"<?=number_format($ap['totalCost'],2)?>"}],
                            "h":[{"t":"<?=number_format($gross,2)?>"}],
                            "i":[{"t":"<?=number_format($ptg,2)?>%"}]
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
                        <?php /*if($filter_sub==2){*/ ?>"c":[{"t":""}],<?php /*;}*/ ?>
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
                            {"a":[{"t":"Sales"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]},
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
        }else{
        ?>
        {
        "status": "0",
        "htmlSetId":"profit_summery_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }   
    }
?>