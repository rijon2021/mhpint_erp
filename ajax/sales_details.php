<?php
    $start          = strtotime($_GET['st']);
    $en             = strtotime($_GET['et']);
    $bID            = intval($_GET['sales_branch']);
    $filter_sub     = intval($_GET['filter_sub']);
    $sale_details   = $_GET['sales_details'];
    $pdfName        = 'Sales Detail';
    $pbStatus       = $db->modulePermission(44,'bID');
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $inv_code=$_GET['inv_code'];
    $q=array();
    if($inv_code!=''){$q[]="s.invoiceNumber='".$inv_code."'";
        $sdType='Invoice ('.$inv_code.')';
    }
    else{
        $q[]='billingDate between '.$start.' and '.$en;
        if($bID!=0){$q[]='sd.bID='.$bID;}
        if($sale_details=='salse_by_cus'){$q[]= 's.cID='.$filter_sub;$sdType='Customer';}
        if($sale_details=='sales_persons'){$q[]= 's.sRepBy='.$filter_sub;$sdType='Salespersons';}
        if($sale_details=='cat'){
            $sdType='Category';
            $pcID=intval($_GET['cat_name']);
            if($pcID!=0){
                $q[]= 'sd.pcID='.$pcID;
            }
        }
        if($sale_details=='item'){
            $sdType='Item';
            $pID=intval($_GET['c_i_code']);
            if($pID!=0){
                $q[]= 'sd.pID='.$pID;
            }
        }
        else{$sdType='Grand Details';}
    }
    $pdfName=$pdfName.' - '.$sdType;
    $q[]=' s.bID in('.implode(',',$pbStatus).')';
    if($filter_sub==1){
        if(!empty($q)){$sq='where '.implode(' and ',$q).' group by invoiceNumber';}
    }else{
        if(!empty($q)){$sq='where '.implode(' and ',$q);}
    }
    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
    elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
    elseif($sby=='sb_in'){$searchOrder = ' order by sd.invoiceNumber '.$orderBy;}
    elseif($sby=='sb_cc'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
    elseif($sby=='sb_ct'){$searchOrder = ' order by sd.pcTitle '.$orderBy;}
    elseif($sby=='sb_pr'){$searchOrder = ' order by sd.pPartNo '.$orderBy;}
    elseif($sby=='sb_pn'){$searchOrder = ' order by sd.pName '.$orderBy;}
    elseif($sby=='sb_qt'){$searchOrder = ' order by sd.quantity '.$orderBy;}
    elseif($sby=='sb_up'){$searchOrder = ' order by sd.unitPrice '.$orderBy;}
    elseif($sby=='sb_tl'){$searchOrder = ' order by sd.amount '.$orderBy;}
    elseif($sby=='sb_sp'){$searchOrder = ' order by u.uFullName '.$orderBy;}
    elseif($sby=='sb_te'){$searchOrder = ' order by s.payTerms '.$orderBy;}
    else{$searchOrder='';}
    if($searchOrder!=''){$sq.= $searchOrder;}
    if($filter_sub==1){

        $query="SELECT
        sd.bName,sd.invoiceNumber,s.payTerms,s.billingDate,
        sum(sd.quantity) as quantity,
        sum(sd.amount) as amount,
        (sum(sd.amount)-sum(sd.cost)) as gross,
        sum(sd.cost) as saleCost,
        c.cCompanyName,c.lCode,
        u.uFullName
        FROM ".$general->table(106)." sd
        left join ".$general->table(30)." s on(s.sID=sd.sID)
        left join ".$general->table(22)." c on(c.cID=s.cID)
        left join ".$general->table(17)." u on(u.uID=s.sRepBy)
        ".$sq."";
        $tSale = $db->fetchQuery($query);
        if(!empty($tSale)){
            $jsArray=array(
                'status'=>1,
                'message'=>'',
                'fixedHeader'=>'',
                'upMainJson'=>'Yes',
                "htmlSetId"=>"sales_details_report",
                'tableClass'=>'only_show table_fixed_header',
                "sortingFunction"=>"sales_details_report",
                'cSby'=>$sby,
                'cOrd'=>$ord,
                "pdfName"=>$pdfName, 
                "divClass"=>"report_table col-lg-12",
            );
            $jsArray['tmeta'][0]=array('title'=>'Sales Details');
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):"All");
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Range','v'=>$general->make_date($start) .' to '.$general->make_date($en));
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Report Type','v'=>$sdType);

            $col=1;
            $jsArray['thead'][0][$col++][]=array('t'=>'SL'         ,'pw'=>6);
            $jsArray['thead'][0][$col++][]=array('t'=>'Branch'       ,'pw'=>14   ,'sby'=>'sb_br');
            $jsArray['thead'][0][$col++][]=array('t'=>'Date' ,'sby'=>'sb_dt' ,'pw'=>20, 'class'=>'nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Invoice ID'     ,'class'=>'nowrap'   ,'pw'=>20,'sby'=>'sb_in');
            $jsArray['thead'][0][$col++][]=array('t'=>'Customer'    ,'pw'=>'auto'     ,'sby'=>'sb_cc');
            $jsArray['thead'][0][$col++][]=array('t'=>'Qnty' ,'sby'=>'sb_qt'   ,'pw'=>10   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Total' ,'sby'=>'sb_tl'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Total Cost' ,'sby'=>'sb_tl'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Gross' ,'sby'=>'sb_cr'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Pay.Terms' ,'sby'=>'sb_te'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Salesperson' ,'sby'=>'sb_sp'   ,'pw'=>25   ,'class'=>'amount_td');

            $i=1;
            $j=0;
            //$unCost=0;
            $totalCost=0;
            $to=$erp->saleSummeryTotalArray();
            $count=count($tSale); 
            $total=$tq=$tCost=$tGross=0;

            foreach($tSale as $ap){
                $col=1;
                $total+=$ap['amount'];
                //$unCost+=$ap['pUnitCost'];
                $tq+=$ap['quantity'];
               // $tCost+=$ap['cost'];
                $tGross+=$ap['gross'];
                $totalCost+=$ap['saleCost'];
                if($ap['gross']<0){$class='amount_td red';}else{$class='amount_td';} ;

                $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['bName']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($ap['billingDate'],'d'));
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['invoiceNumber'],'hrf'=>MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['cCompanyName'],'hrf'=>MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode'],'trg'=>'b');
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['quantity'] ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['amount'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['saleCost'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['gross'],2) ,'class'=>$class);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['payTerms']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['uFullName']);
                $j++;
                $i++;
            }


            $col=1;
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tq ,'class'=>'amount_td'); 
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($total,2),'class'=>'amount_td'); 
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($totalCost,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tGross,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');

            $jsArray['total'][0]['type']='table';
            $jsArray['total'][0]['table']=array(
                'status'=>1,
                'tableClass'=>'table top_right',
                'htmlSetId'=>'f_total',
            );
            $i=0;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Sales');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($total,2),'class'=>'amount_td');
            $i++;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Cost');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($totalCost,2),'class'=>'amount_td');
            $i++;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Gross');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tGross,2),'class'=>'amount_td'); 



            echo json_encode($jsArray);
/*            if(1==2){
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
                "htmlSetId":"sales_details_report",
                "tableClass":"only_show table_fixed_header",
                "sortingFunction":"sales_details_report",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "pdfName":"<?=$pdfName?>",
                "divClass":"report_table col-lg-12",
                "tmeta":[
                    {"title":"Sales Details"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"<?=$sdType?>"}
                        ]
                    }
                ],
                <?php
                    $col=1;
                ?>
                "thead":[{
                    "<?=$col++?>":[{"t":"SL","pw":6}],
                    "<?=$col++?>":[{"t":"Branch","sby":"sb_br","pw":14}],
                    "<?=$col++?>":[{"t":"Date","sby":"sb_dt","class":"nowrap"}],
                    "<?=$col++?>":[{"t":"Invoice ID","sby":"sb_in","class":"nowrap"}],
                    "<?=$col++?>":[{"t":"Customer","sby":"sb_cc","pw":"auto"}],
                    "<?=$col++?>":[{"t":"Qnty","sby":"sb_qt","class":"amount_td","pw":10}],
                    "<?=$col++?>":[{"t":"Total","sby":"sb_tl","class":"amount_td","pw":25}],
                    "<?=$col++?>":[{"t":"Total Cost","sby":"sb_tl","class":"amount_td","pw":25}],
                    "<?=$col++?>":[{"t":"Gross","sby":"sb_cr","class":"amount_td","pw":25}],
                    "<?=$col++?>":[{"t":"Pay.Terms","sby":"sb_te","class":"amount_td","pw":25}],
                    "<?=$col++?>":[{"t":"Salesperson","sby":"sb_sp","class":"amount_td","pw":25}]
                }],
                "tbody":[
                    <?php
                        $unCost=0;
                        $totalCost=0;
                        $to=$erp->saleSummeryTotalArray();
                        $count=count($tSale);
                        $i=1;
                        $total=$tq=$tCost=$tGross=0;
                        //                    $general->arrayContentShow($tSale);
                        foreach($tSale as $ap){
                            $col=1;
                            $total+=$ap['amount'];
                            //                            $unCost+=$ap['pUnitCost'];
                            $tq+=$ap['quantity'];
                            //                            $tCost+=$ap['cost'];
                            $tGross+=$ap['gross'];
                            $totalCost+=$ap['saleCost'];
                        ?>{"<?=$col++?>":[{"t":"<?=$i?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['bName']?>"}],
                            "<?=$col++?>":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['invoiceNumber']?>","hrf":"<?=MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['cCompanyName']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
                            "<?=$col++?>":[{"t":"<?=$ap['quantity']?>","class":"amount_td"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['amount'],2)?>","class":"amount_td"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['saleCost'],2)?>","class":"amount_td"}],
                            "<?=$col++?>":[{"t":"<?=number_format($ap['gross'],2)?>","class":"amount_td <?php if($ap['gross']<0){echo 'red';}?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['payTerms']?>"}],
                            "<?=$col++?>":[{"t":"<?=$ap['uFullName']?>"}]}<?php if($i<$count){echo ',';}$i++;}
                        $col=1;
                    ?>
                ],
                "tfoot":[{
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"TOTAL"}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":"<?=$tq?>","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"<?=number_format($totalCost,2)?>","class":"amount_td"}],
                    "<?=$col++?>":[{"t":"<?=number_format($tGross,2)?>","class":"amount_td"}],
                    "<?=$col++?>":[{"t":""}],
                    "<?=$col++?>":[{"t":""}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[
                            {"a":[{"t":"Total Sales :"}],"b":[{"t":"<?=number_format($total,2)?>"}]},
                            {"c":[{"t":"Total Cost :"}],"d":[{"t":"<?=number_format($totalCost,2)?>"}]},
                            {"e":[{"t":"Total Gross :"}],"f":[{"t":"<?=number_format($tGross,2)?>"}]}
                        ]
                    }
                }]
            }
        <?php if(1==2){ ?></script><?php
            }  */
        }
        else{
        ?>
        {
        "status": "0",
        "htmlSetId":"sales_details_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }else{

        $query="SELECT
        sd.bName,sd.invoiceNumber,sd.pcTitle,sd.pPartNo,sd.pName,sd.quantity,sd.unitPrice,sd.amount,
        sd.cost,s.payTerms,
        s.billingDate,sd.pUnitCost,
        (sd.pUnitCost*sd.quantity) as saleCost,
        (sd.amount-(sd.pUnitCost*sd.quantity)) as gross,
        c.cCompanyName,c.lCode,
        u.uFullName
        FROM ".$general->table(106)." sd
        left join ".$general->table(30)." s on(s.sID=sd.sID)
        left join ".$general->table(22)." c on(c.cID=s.cID)
        left join ".$general->table(17)." u on(u.uID=s.sRepBy)
        ".$sq."
        ";
        $tSale = $db->fetchQuery($query);
        if(!empty($tSale)){
            $jsArray=array(
                'status'=>1,
                'message'=>'',
                'fixedHeader'=>'',
                'upMainJson'=>'Yes',
                "htmlSetId"=>"sales_details_report",
                'tableClass'=>'only_show table_fixed_header',
                "sortingFunction"=>"sales_details_report",
                'cSby'=>$sby,
                'cOrd'=>$ord, 
                "divClass"=>"report_table col-lg-12",
                "pdfName"=>$pdfName,
                'pdfPageType'=>'a4'
            );
            $jsArray['tmeta'][0]=array('title'=>'Sales Details');
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Branch','v'=>($bID!=0)?$erp->branchNameByID($bID):"All");
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Range','v'=>$general->make_date($start) .' to '.$general->make_date($en));
            $jsArray['tmeta'][1]['info'][]=array('t'=>'Report Type','v'=>$sdType);

            $col=1;
            $jsArray['thead'][0][$col++][]=array('t'=>'SL'         ,'pw'=>6);
            $jsArray['thead'][0][$col++][]=array('t'=>'Branch'       ,'pw'=>14   ,'sby'=>'sb_br');
            $jsArray['thead'][0][$col++][]=array('t'=>'Date' ,'sby'=>'sb_dt' ,'pw'=>20, 'class'=>'nowrap');
            $jsArray['thead'][0][$col++][]=array('t'=>'Invoice ID'     ,'class'=>'nowrap','pw'=>20  ,'sby'=>'sb_in');
            $jsArray['thead'][0][$col++][]=array('t'=>'Customer'    ,'pw'=>'auto'     ,'sby'=>'sb_cc');
            $jsArray['thead'][0][$col++][]=array('t'=>'Pack Size' ,'sby'=>'sb_pr'   ,'pw'=>25);
            $jsArray['thead'][0][$col++][]=array('t'=>'Item' ,'sby'=>'sb_pn'   ,'pw'=>40);
            $jsArray['thead'][0][$col++][]=array('t'=>'Qnty' ,'sby'=>'sb_qt'   ,'pw'=>10   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'U.Price' ,'sby'=>'sb_up'   ,'pw'=>15   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Total' ,'sby'=>'sb_tl'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Un.Cost' ,'sby'=>'sb_tl'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Total Cost' ,'sby'=>'sb_tl'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Gross' ,'sby'=>'sb_cr'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Pay.Terms' ,'sby'=>'sb_te'   ,'pw'=>25   ,'class'=>'amount_td');
            $jsArray['thead'][0][$col++][]=array('t'=>'Salesperson' ,'sby'=>'sb_sp'   ,'pw'=>25   ,'class'=>'amount_td');

            $i=1;
            $j=0;
            $unCost=0;
            $totalCost=0;
            //  $to=$erp->saleSummeryTotalArray();
            $count=count($tSale); 
            $total=$tq=$tCost=$tGross=0;

            foreach($tSale as $ap){
                $col=1;
                $total+=$ap['amount'];
                $unCost+=$ap['pUnitCost'];
                $tq+=$ap['quantity'];
                $tCost+=$ap['cost'];
                $tGross+=$ap['gross'];
                $totalCost+=$ap['saleCost'];
                if($ap['gross']<0){$class='amount_td red';}else{$class='amount_td';} ;

                $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['bName']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$general->make_date($ap['billingDate'],'d'));
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['invoiceNumber'],'hrf'=>MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['cCompanyName'],'hrf'=>MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode'],'trg'=>'b');
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['pPartNo']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['pName']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['quantity'] ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['unitPrice'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['amount'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['pUnitCost'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['saleCost'],2) ,'class'=>'amount_td');
                $jsArray['tbody'][$j][$col++][]=array('t'=>number_format($ap['gross'],2) ,'class'=>$class); 
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['payTerms']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$ap['uFullName']);
                $j++;
                $i++;
            }


            $col=1;
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>'');
            $jsArray['tfoot'][0][$col++][]=array('t'=>$tq ,'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>''); 
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($total,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($unCost,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($totalCost,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>number_format($tGross,2),'class'=>'amount_td');
            $jsArray['tfoot'][0][$col++][]=array('t'=>''); 
            $jsArray['tfoot'][0][$col++][]=array('t'=>''); 

            $jsArray['total'][0]['type']='table';
            $jsArray['total'][0]['table']=array(
                'status'=>1,
                'tableClass'=>'table top_right',
                'htmlSetId'=>'f_total',
            );
            $i=0;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Sales');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($total,2),'class'=>'amount_td');
            $i++;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Cost');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($totalCost,2),'class'=>'amount_td');
            $i++;
            $col=1;
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'Total Gross');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
            $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>number_format($tGross,2),'class'=>'amount_td'); 



            echo json_encode($jsArray);

            /*            if(1==2){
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
            "htmlSetId":"sales_details_report",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"sales_details_report",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "pdfName":"<?=$pdfName?>",
            "divClass":"report_table col-lg-12",
            "tmeta":[
            {"title":"Sales Details"},
            {
            "info":
            [
            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
            {"t":"Report Type","v":"<?=$sdType?>"}
            ]
            }
            ],
            <?php
            $col=1;
            ?>
            "thead":[{
            "<?=$col++?>":[{"t":"SL","pw":6}],
            "<?=$col++?>":[{"t":"Branch","sby":"sb_br","pw":14}],
            "<?=$col++?>":[{"t":"Date","sby":"sb_dt","class":"nowrap"}],
            "<?=$col++?>":[{"t":"Invoice ID","sby":"sb_in","class":"nowrap"}],
            "<?=$col++?>":[{"t":"Customer","sby":"sb_cc","pw":"auto"}],
            "<?=$col++?>":[{"t":"Part","sby":"sb_pr","pw":25}],
            "<?=$col++?>":[{"t":"Item","sby":"sb_pn","pw":40}],
            "<?=$col++?>":[{"t":"Qnty","sby":"sb_qt","class":"amount_td","pw":10}], 
            "<?=$col++?>":[{"t":"U.Price","sby":"sb_up","class":"amount_td","pw":15}], 
            "<?=$col++?>":[{"t":"Total","sby":"sb_tl","class":"amount_td","pw":25}],     
            "<?=$col++?>":[{"t":"Un.Cost","sby":"sb_tl","class":"amount_td","pw":25}],  
            "<?=$col++?>":[{"t":"Total Cost","sby":"sb_tl","class":"amount_td","pw":25}],  
            "<?=$col++?>":[{"t":"Gross","sby":"sb_cr","class":"amount_td","pw":25}],    
            "<?=$col++?>":[{"t":"Pay.Terms","sby":"sb_te","class":"amount_td","pw":25}],
            "<?=$col++?>":[{"t":"Salesperson","sby":"sb_sp","class":"amount_td","pw":25}]
            }],
            "tbody":[
            <?php
            $unCost=0;
            $totalCost=0;
            $to=$erp->saleSummeryTotalArray();
            $count=count($tSale);
            $i=1;
            $total=$tq=$tCost=$tGross=0;
            //                    $general->arrayContentShow($tSale);
            foreach($tSale as $ap){
            $col=1;
            $total+=$ap['amount'];
            $unCost+=$ap['pUnitCost'];
            $tq+=$ap['quantity'];
            $tCost+=$ap['cost'];
            $tGross+=$ap['gross'];
            $totalCost+=$ap['saleCost'];
            ?>{"<?=$col++?>":[{"t":"<?=$i?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['bName']?>"}],
            "<?=$col++?>":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['invoiceNumber']?>","hrf":"<?=MODULE_SALSE_DETAILS.'&inv_code='.$ap['invoiceNumber']?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['cCompanyName']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$ap['lCode']?>","trg":"b"}],
            "<?=$col++?>":[{"t":"<?=$ap['pPartNo']?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['pName']?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['quantity']?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($ap['unitPrice'],2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($ap['amount'],2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($ap['pUnitCost'],2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($ap['saleCost'],2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($ap['gross'],2)?>","class":"amount_td <?php if($ap['gross']<0){echo 'red';}?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['payTerms']?>"}],
            "<?=$col++?>":[{"t":"<?=$ap['uFullName']?>"}]}<?php if($i<$count){echo ',';}$i++;}
            $col=1;
            ?>
            ],
            "tfoot":[{
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":"TOTAL"}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":"<?=$tq?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format( $unCost,2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($totalCost,2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":"<?=number_format($tGross,2)?>","class":"amount_td"}],
            "<?=$col++?>":[{"t":""}],
            "<?=$col++?>":[{"t":""}]
            }],
            "total":[{
            "type":"table",
            "table":{
            "status":1,
            "tableClass":"table top_right",
            "htmlSetId":"f_total",
            "tbody":[
            {"a":[{"t":"Total Sales :"}],"b":[{"t":"<?=number_format($total,2)?>"}]},
            {"c":[{"t":"Total Cost :"}],"d":[{"t":"<?=number_format($totalCost,2)?>"}]},
            {"e":[{"t":"Total Gross :"}],"f":[{"t":"<?=number_format($tGross,2)?>"}]}
            ]
            }
            }]
            }
            <?php if(1==2){ ?></script><?php
            } */
        }
        else{
        ?>
        {
        "status": "0",
        "htmlSetId":"sales_details_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }
?>