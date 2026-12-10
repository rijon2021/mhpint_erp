<?php  
    $pbStatus=$db->modulePermission(69,'bID');
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    $bID        = intval($_GET['sales_branch']);
    //echo $bID;
    $pcID       = intval($_GET['c_cate']);
    $brID       = intval($_GET['c_brand']);
    $pID        = intval($_GET['c_i_code']);
    $sType      = $_GET['st_type'];
    $filter_by  = $_GET['stock_moving_report'];
    $filter_sub = intval($_GET['filter_sub']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    else{
        $en=$general->make_future_timestamp(1,$en);
        $en=date('d-m-Y',$en);
        $en=strtotime($en);
        $en--;
    }                                                    
    $q=array();
    $dq=array();
    if($pcID!=0||$brID!=0){
        if($pcID!=0){
            $productList=$db->selectAll($general->table(8),'where pcID='.$pcID,'pID');
        }
        elseif($brID!=0){
            $productList=$db->selectAll($general->table(8),'where brID='.$brID,'pID');
        }

        if(empty($productList)){
            if($pID!=0){
                $q[]='sl.bID=0';
                $dq[]='s_l.bID=0';
            }
        }
        else{
            $pIDs=array();foreach($productList as $p){$pIDs[]=$p['pID'];}
            $q[]='sl.pID in('.implode(',',$pIDs).')';
            $dq[]='s_l.pID in('.implode(',',$pIDs).')';
        }

    }
    if($pID!=0){
        $q[]='sl.pID='.$pID;
        $dq[]='s_l.pID='.$pID;
    }
    $q[]='sl.bID in('.implode(',',$pbStatus).')';
    $dq[]='s_l.bID in('.implode(',',$pbStatus).')';
    $q[]='sl.orderDate between '.$start.' and '.$en;
    $dq[]='s_l.orderDate between '.$start.' and '.$en;
    if($bID!=0){
        $q[]='sl.bID='.$bID;
        $dq[]='s_l.bID='.$bID;
    }
    $q[]='sl.changeType in('.PRODUCT_ST_CH_BY_SELL.','.PRODUCT_ST_CH_BY_SELL_EDIT.')';
    $dq[]='s_l.changeType in('.PRODUCT_ST_CH_BY_SELL.','.PRODUCT_ST_CH_BY_SELL_EDIT.')';
    if($filter_by=='sales_persons'||$filter_by=='salse_by_cus' || $filter_by=='all_cus_stock'){
        if($filter_by=='salse_by_cus'){
            $sIDs=$db->selectAll($general->table(30),'where cID='.$filter_sub,'sID');
        }
        elseif($filter_by=='all_cus_stock'){
            $query='SELECT 
            s.cID,c.ccID,s.sID
            FROM '.$general->table(30).' s
            inner join '.$general->table(22).' c on (s.cID=c.cID)
            WHERE c.cCID='.$filter_sub;
           $sIDs=$db->fetchQuery($query); 
        }
        else{
            $sdQuery="select s.sID from sale s left join customer c on(c.cID=s.cID) where c.cRepBy=".$filter_sub;
            $sIDs=$db->fetchQuery($sdQuery);
            //            $sIDs=$db->selectAll($general->table(30),'where createdBy='.$filter_sub,'sID');
        }
        $sd=array();foreach($sIDs as $s){$sd[$s['sID']]=$s['sID'];}
        if(!empty($sd)){
            $q[]='sl.refID in('.implode(',',$sd).')';
            $dq[]='s_l.refID in('.implode(',',$sd).')';
        }
        else{$q[]='sl.pslID=0';$dq[]='sl.pslID=0';}
    }
    $dq=implode(' and ',$dq);
    if($sType=='d'){$ddO=' and s_l.bID=sl.bID ';}else{$ddO='';}
    $dqOut="(select COALESCE(SUM(s_l.changeStock),0) from  stock_log s_l where s_l.changeStock<0 and s_l.pID=sl.pID".$ddO." and ".$dq.")";
    $q[]="p.pID!=''";

    if($filter_by=='slow_moving'||$filter_by=='fast_moving'){
        $mov=-(intval($_GET['mov']));
        if($filter_by=='fast_moving'){
            $mv='<=';
        }
        else{
            $mv='>=';
        }
        $q[]=$dqOut.' '.$mv.' '.$mov;
    }

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    $sOrder=array(
        'sb_br'=>'b.bName',
        'sb_bn'=>'p.brTitle',
        'sb_ct'=>'p.pcTitle',
        'sb_pi'=>'p.prdCode',
        'sb_pr'=>'p.pPartNo',
        'sb_pi'=>'p.pName',
        'sb_so'=>'stockOut'
    );
    $sq='where '.implode(' and ',$q);
    $searchOrder=$general->searchOrder($sby,$ord,$sOrder);


    if($sType=='d'){$groupBy='sl.pID,b.bID';}else{$groupBy='sl.pID';} 
    $query="
    select
    p.pID,p.brTitle,p.pcID,p.pcTitle,p.pPartNo,p.prdCode,p.pName,
    b.bName,
    ".$dqOut." as stockOut
    from stock_log sl 
    left join v_productlist p on(p.pID=sl.pID)
    left join branch b on(b.bID=sl.bID)
    ".$sq."
    group by ".$groupBy."
    ".$searchOrder;
    $valuation=$db->fetchQuery($query);
    //    $general->tableScrolScript();
    if(!empty($valuation)){
        $jsArray=array(
            'status'=>1,
            'message'=>'',
            'fixedHeader'=>'',
            'divClass'=>'report_table',
            'upMainJson'=>'Yes',
            'htmlSetId'=>'stock_moving_report',
            'tableClass'=>'only_show table_fixed_header',
            'sortingFunction'=>'stock_moving_report',
            'cSby'=>$sby,
            'cOrd'=>$ord,
            "pdfType"=>"cell",
            "pdfPageType"=>"a4",
            'pdfName'=>'Stock moving'
        );
        $jsArray['tmeta'][0]=array('title'=>'Stock Moving');
        $jsArray['tmeta'][0]['info']['t']=array('Branch','Range');
        $jsArray['tmeta'][0]['info']['v']=array(
            ($bID!=0)?$erp->branchNameByID($bID):"All" ,
            $general->make_date($start) .' to '.$general->make_date($en)
        );
        $col=1;
        $jsArray['thead'][0][$col++][]=array('t'=>'SL'          ,'pw'=>6        ,'sb_bn'=>'sb_bn');
        if($sType=='d'){
            $jsArray['thead'][0][$col++][]=array('t'=>'BRANCH'      ,'pw'=>20       ,'sby'=>'sb_br');
        }
        $jsArray['thead'][0][$col++][]=array('t'=>'Brand'       ,'pw'=>16       ,'sby'=>'sb_bn');
        $jsArray['thead'][0][$col++][]=array('t'=>'Category'    ,'pw'=>24       ,'sby'=>'sb_ct');
        $jsArray['thead'][0][$col++][]=array('t'=>'ID No'       ,'pw'=>24       ,'sby'=>'sb_pi');
        $jsArray['thead'][0][$col++][]=array('t'=>'Pack Size'     ,'pw'=>24       ,'sby'=>'sb_pr');
        $jsArray['thead'][0][$col++][]=array('t'=>'Item Name'   ,'pw'=>'auto'   ,'sby'=>'sb_pi');
        $jsArray['thead'][0][$col++][]=array('t'=>'Stock Out'   ,'pw'=>24       ,'sby'=>'sb_so',"class"=>"amount_td");

        $to=$erp->profitSummeryTotalArray();
        $i=1;
        $j=0;
        $tOut=0;
        foreach($valuation as $p){
            $col=1;
            $tOut+=$p['stockOut'];
            $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
            if($sType=='d'){
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['bName']);
            }
            $jsArray['tbody'][$j][$col++][]=array('t'=>$p['brTitle']);
            $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pcTitle'],'hrf'=>MODULE_STOCK_MOVING.'&sales_branch='.$bID.'&st='.$_GET['st'].'&et='.$_GET['et'].'&filter_by=sale&s_type=d&c_cate='.$p['pcID']);
            $jsArray['tbody'][$j][$col++][]=array('t'=>$p['prdCode']);
            $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pPartNo']);
            $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pName'],'hrf'=>MODULE_STOCK_MOVING.'&sales_branch='.$bID.'&st='.$_GET['st'].'&et='.$_GET['et'].'&filter_by=sale&s_type=d&c_i_code='.$p['pID']);
            $jsArray['tbody'][$j][$col++][]=array('t'=>-$p['stockOut']);
            $j++;
            $i++;
        }
        $col=1;
        $jsArray['tfoot'][0][$col++][]=array('t'=>'');
        if($sType=='d'){$jsArray['tfoot'][0][$col++][]=array('t'=>'');}
        $jsArray['tfoot'][0][$col++][]=array('t'=>'');
        $jsArray['tfoot'][0][$col++][]=array('t'=>'');
        $jsArray['tfoot'][0][$col++][]=array('t'=>'');
        $jsArray['tfoot'][0][$col++][]=array('t'=>'');
        $jsArray['tfoot'][0][$col++][]=array('t'=>'TOTAL Qty',"class"=>"amount_td");
        $jsArray['tfoot'][0][$col++][]=array('t'=>-$tOut);
        //        $general->arrayContentShow($valuation);
        $jsArray['total'][0]['type']='table';
        $jsArray['total'][0]['table']=array(
            'status'=>1,
            'tableClass'=>'purchase_bottom_right_table balance_check',
            'htmlSetId'=>'f_total',
        );
        $i=0;
        $col=1;
        $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'TOTAL Qty');
        $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>'&nbsp;&#58&nbsp;');
        $jsArray['total'][0]['table']['tbody'][$i][$col++][]=array('t'=>-($tOut),'class'=>'amount_td');
        if(1==2){ ?><script type="text/javascript"> var d=<?php }
        /*
        ?>
        {
        <?php
        $col=1;
        ?>
        "thead":[{
        "<?=$col++?>":[{"t":"SL","sby":"sb_bn","pw":"6"}],
        <?php if($sType=='d'){?>"<?=$col++?>":[{"t":"BRANCH","sby":"sb_br","pw":"15"}],<?php } ?>
        "<?=$col++?>":[{"t":"Brand","sby":"sb_bn","pw":"16"}],
        "<?=$col++?>":[{"t":"Category","sby":"sb_ct","pw":"24"}],
        "<?=$col++?>":[{"t":"ID No","sby":"sb_pi","pw":"24"}],
        "<?=$col++?>":[{"t":"Part No","sby":"sb_pr","pw":"24"}],
        "<?=$col++?>":[{"t":"Item Name","sby":"sb_pi","pw":"auto"}],
        "<?=$col++?>":[{"t":"Stock Out","sby":"sb_so","pw":"24","class":"amount_td"}]
        }],
        "tbody":[
        <?php
        $to=$erp->profitSummeryTotalArray();
        $count=count($valuation);
        $i=1;
        $tOut=0;
        foreach($valuation as $p){
        $col=1;
        $tOut+=$p['stockOut'];
        ?>
        <?php
        if($i<$count){echo ',';}
        $i++;
        }
        $col=1;
        ?>
        ],
        "tfoot":[],
        "total":[{
        "type":"table",
        "table":{
        "status":1,
        "tableClass":"purchase_bottom_right_table balance_check",
        "htmlSetId":"f_total",
        "tbody":[
        {"a":[{"t":"TOTAL Qty","th":"b"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=-($tOut)?>"}]}
        ]
        }
        }]
        }
        <?php
        if(1==2){ ?></script><?php }
        */
        echo json_encode($jsArray);
    }
    else{
    ?>
    {
        "status": "0",
        "htmlSetId":"stock_moving_report",
        "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
