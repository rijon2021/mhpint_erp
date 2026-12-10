<?php
    $pbStatus = $db->modulePermission(93,'bID');
    $q=array();
    $sTpe= $_GET['stock_valuation_report'];


    $brID=intval($_GET['c_brand']);
    if($brID>0)$q[]='p.brID='.$brID;
    $pcID=intval($_GET['cat_name']);
    if($pcID>0)$q[]='p.pcID='.$pcID;
    $pID=intval($_GET['c_i_code']);
    if($pID>0)$q[]='p.pID='.$pID;
    if(isset($_GET['ziro'])){$ziro=1;}else{$ziro=0;}
    $bID=intval($_GET['sales_branch']);
    if($bID!=0){
        $b=$erp->branchInfoByID($bID);
        if(!empty($b)){
            $q[]="p.pID!=''";
            $dqIn="(select COALESCE(SUM(s_l.changeStock),0) from  stock_log s_l where s_l.changeStock>0 and s_l.pID=sl.pID and s_l.bID=".$bID.")";
            $dqOut="(select COALESCE(SUM(s_l.changeStock),0) from  stock_log s_l where s_l.changeStock<0 and s_l.pID=sl.pID and s_l.bID=".$bID.")";
            if(!empty($q)){$sq='where '.implode(' and ',$q);}else{$sq='';}
            $query="
            select
            p.pID,p.brTitle,p.pcTitle,p.pPartNo,p.prdCode,p.pName,p.cuTitle,p.pUnitCost,
            ".$dqIn." as stockIn, ".$dqOut." as stockOut,
            (".$dqIn." + ".$dqOut.") as balance
            from stock_log sl 
            left join v_productlist p on(p.pID=sl.pID)
            ".$sq." and sl.bID=".$bID."
            group by sl.pID
            ";
            if($ziro==1){
                $query.=' having balance!=0';
            }
            $query.=' order by p.pcOrder,p.pName';
            $valuation=$db->fetchQuery($query);
            if(!empty($valuation)){
                //                $general->arrayContentShow($valuation);
                $col=0;
                $total=1;
                if(1==2){ ?><script type="text/javascript">var d= <?php }
                ?>
                {
                    "status":1,
                    "message":"",
                    "fixedHeader":"",
                    "upMainJson":"Yes",
                    "htmlSetId":"stock_valuation_report",
                    "tableClass":"only_show table_fixed_header",
                    "divClass":"report_table",
                    "pdfType":"cell",
                    "tmeta":[
                        {"title":"Stock Valuation"},
                        {
                            "info":
                            [
                                {"t":"","v":""}
                            ]
                        }
                    ],
                    "thead":[{
                        "<?=$col++?>":[{"t":"SL","pw":"10"}],
                        "<?=$col++?>":[{"t":"Category","pw":"20"}],
                        "<?=$col++?>":[{"t":"ID","pw":"20"}],
                        "<?=$col++?>":[{"t":"Part No","pw":"20"}],
                        "<?=$col++?>":[{"t":"Item","pw":"auto"}],
                        "<?=$col++?>":[{"t":"Stock In","pw":"20","class":"center"}],
                        "<?=$col++?>":[{"t":"Stock Out","pw":"20","class":"center"}],
                        "<?=$col++?>":[{"t":"In Hand","pw":"20","class":"center"}],
                        "<?=$col++?>":[{"t":"Cost","pw":"20","class":"amount_td"}],
                        "<?=$col++?>":[{"t":"Total Value","pw":"22","width":"85","class":"amount_td"}]
                    }],
                    "tbody":[
                        <?php
                            $tb=0;
                            $stIn=0;
                            $stOut=0;
                            $count=count($valuation);
                            $i=1;
                            foreach($valuation as $p){
                                $col=0;
                                $stIn+=$p['stockIn'];
                                $stOut+=$p['stockOut'];
                                $tt=($p['balance']*$p['pUnitCost']);$tb+=$tt;
                            ?>
                            {
                                "<?=$col++?>":[{"t":"<?=$total++?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['pcTitle']?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['prdCode']?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['pPartNo']?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['pName']?>","hrf":"<?=MODULE_ITEM_STATMENT.'&p_code='.$p['pID']?>","trg":"b"}],
                                "<?=$col++?>":[{"t":"<?=$p['stockIn']?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['stockOut']?>"}],
                                "<?=$col++?>":[{"t":"<?=$p['balance']?>"<?=($p['balance']<1)?',"class":"invz_bold"':''?>}],
                                "<?=$col++?>":[{"t":"<?=number_format($p['pUnitCost'],2)?>"}],
                                "<?=$col++?>":[{"t":"<?=number_format($tt,2)?>"}]}<?php
                                if($i<$count){echo ',';}
                                $i++;
                            }
                            $col=0;
                        ?>
                    ],
                    "tfoot":[{
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":"TOTAL"}],
                        "<?=$col++?>":[{"t":"<?=$stIn?>"}],
                        "<?=$col++?>":[{"t":"<?=$stOut?>"}],
                        "<?=$col++?>":[{"t":"<?=$stIn+$stOut?>"}],
                        "<?=$col++?>":[{"t":""}],
                        "<?=$col++?>":[{"t":"<?=number_format($tb,2)?>"}]
                    }],
                    "total":[{
                        "type":"table",
                        "table":{
                            "status":1,
                            "tableClass":"purchase_bottom_right_table balance_check",
                            "htmlSetId":"f_total",
                            "tbody":[
                                {"a":[{"t":"Total","th":"b"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($tb,2)?>"}]}
                            ]
                        }
                    }]
                }
            <?php  if(1==2){?></script><?php } 
            }else{

            ?>
            {
            "status": "0",
            "htmlSetId":"stock_valuation_report",
            "message": [{"m":"<?=m(222)?>"}]
            }
            <?php
            }
        }else{
        ?>
        {
        "status": "0",
        "htmlSetId":"stock_valuation_report",
        "message": [{"m":"<h2>Invalid Brnch</h2>"}]
        }
        <?php }
    }
    else{
        $nLink = array();
        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_bn'){$searchOrder = ' order by p.brTitle '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by p.PcTitle '.$orderBy;}
            elseif($sby=='sb_pr'){$searchOrder = ' order by p.pPartNo '.$orderBy;}
            elseif($sby=='sb_pn'){$searchOrder = ' order by p.pName '.$orderBy;}
            elseif($sby=='sb_ts'){$searchOrder = ' order by totalStock '.$orderBy;}
            elseif($sby=='sb_cs'){$searchOrder = ' order by p.pUnitCost '.$orderBy;}
            elseif($sby=='sb_tv'){$searchOrder = ' order by totalValue '.$orderBy;}
            elseif($sby=='sb_b'){
                $br=intval($_GET['br']);
                if(in_array($br,$pbStatus)){
                    $sby.='&br='.intval(@$_GET['br']);
                    $searchOrder = " order by MAX(CASE WHEN s.bID = ".$br." THEN s.currentQuantity end) ".$orderBy;   
                }
                else{
                    SetMessage(63,'Branch order request.');
                    $searchOrder=' order by pcOrder,pName asc';
                }
            }else{$searchOrder=' order by pcOrder,pName asc';}
        }
        else{
            $searchOrder=' order by pcOrder,pName asc';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){
            $searchArray = array(
                'pc_brand'  =>'p.brID',
                'pc_cat'    =>'p.pcID',
                'pc_pr'     =>'p.pPartNo',
                'pc_name'   =>'p.pName',
            );
            $sq=array();
            foreach($searchArray as $k=>$v){
                $qq=$general->searchQueryCreate($k,$v);
                if(!empty($qq['q'])){
                    $sq[]=$qq['q'];
                    $nLink[$qq['u'][0]]=$qq['u'][1];
                    $nLink['s']='s';
                }
            }
        }
        $nextLink = '';
        if(!empty($nLink)){foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}}
        if(!empty($q)){$sQuery = ' where '. implode(' and ',$q);}
        else{$sQuery='';}

        $query="select p.pID,p.brTitle,p.pcTitle,p.pPartNo,p.pName,p.pUnitCost,";
        $bq=array();foreach($pbStatus as $b){$bq[]="ifnull(MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end),0) '".$b."'
            ";}
        $query.=implode(',',$bq);
        $bq=array();foreach($pbStatus as $b){$bq[]="ifnull(MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end),0)
            ";}
        $tsQry = '('.implode('+',$bq).')';
        $query.=','.$tsQry.'as totalStock,('.$tsQry.'*p.pUnitCost) as totalValue';
        $query.="
        from stock s
        left join v_productlist p on(s.pID=p.pID)".$sQuery.' group by p.pID';
        if($ziro==1){
            $query.=' having (';
            $bq=array();foreach($pbStatus as $b){$bq[]="ifnull(MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end),0)";}
            //            $query.=implode('+',$bq).')>0';
            $query.=implode(' !=0 or ',$bq).')
            ';
        }
        $query.=$searchOrder;

        //        $rowPP = 30;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        //        $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
        $products   = $db->fetchQuery($query);
        //        $general->arrayContentShow($products);
        $total      = 1;
        // $general->tableScrolScript();
        // $branchs= $db->selectAll($general->table(39),'where IsActive=1 and bID in('.implode(',',$pbStatus).')','bID,bName');
        $query='
        SELECT 
        bID,bName,bOrder
        FROM
        '.$general->table(39).'
        where IsActive=1 and bID in('.implode(',',$pbStatus).')
        ORDER by  bOrder
        ';
        $branchs=$db->fetchQuery($query);
        $totalValue=0;
        if(1==2){ ?><script type="text/javascript">var d= <?php }
            $col=0;
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"stock_valuation_report",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"stock_valuation_report",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "divClass":"report_table",
            "pdfType":"cell",
            "tmeta":[
                {"title":"Stock Valuation"},
                {
                    "info":
                    [
                        {"t":"","v":""}
                    ]
                }
            ],
            "thead":[{
                "<?=$col++?>":[{"t":"SL","pw":"10"}],
                "<?=$col++?>":[{"t":"Brand","sby":"sb_bn","pw":"20"}],
                "<?=$col++?>":[{"t":"Category","sby":"sb_ct","pw":"20"}],
                "<?=$col++?>":[{"t":"Pack Size","sby":"sb_pr","pw":"20"}],
                "<?=$col++?>":[{"t":"Item","sby":"sb_pn","pw":"auto"}],
                <?php
                    $tp=array();
                    foreach($branchs as $b){
                        $tp[$b['bID']]=0;
                    ?>"<?=$col++?>":[{"t":"<?=$b['bName']?>","sby":"sb_b&br=<?=$b['bID']?>","pw":"15","class":"center"}],
                    <?php } ?>
                "<?=$col++?>":[{"t":"Total","pw":"20","sby":"sb_ts","class":"center"}],
                "<?=$col++?>":[{"t":"Cost","pw":"20","sby":"sb_cs","class":"amount_td"}],
                "<?=$col++?>":[{"t":"Total Value","pw":"20","sby":"sb_tv","class":"amount_td"}]
            }],
            "tbody":[
                <?php
                    $tb=0;
                    $count=count($products);
                    $i=1;
                    foreach($products as $p){
                        $col=0;
                    ?>{
                        "<?=$col++?>":[{"t":"<?=$total++?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['brTitle']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['pcTitle']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['pPartNo']?>"}],
                        "<?=$col++?>":[{"t":"<?=trim(preg_replace('/\s+/', ' ', $p['pName']))?>","hrf":"<?=MODULE_ITEM_STATMENT.'&p_code='.$p['pID']?>","trg":"b"}],
                        <?php foreach($branchs as $b){$tp[$b['bID']]+=intval($p[$b['bID']]);?>
                            "<?=$col++?>":[{"t":"<?=intval($p[$b['bID']])?>"}],<?php } 
                            if($p['totalStock']<0){$class='invz_bold';}else{$class='invzb_bold';}
                        ?>

                        "<?=$col++?>":[{"t":"<?=$p['totalStock']?>","class":"<?=$class?>"}],
                        "<?=$col++?>":[{"t":"<?=number_format($p['pUnitCost'],2)?>"}],
                        <?php $totalValue+=$p['totalValue']; ?>
                        "<?=$col++?>":[{"t":"<?=number_format($p['totalValue'],2)?>"}]}

                    <?php if($i<$count){echo ',';}$tb+=$p['totalStock'];$i++;}$col=0;?>
            ],
            "tfoot":[{
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":"TOTAL"}],
                <?php foreach($branchs as $b){ ?>
                    "<?=$col++?>":[{"t":"<?=$tp[$b['bID']]?>"}],
                    <?php } ?>
                "<?=$col++?>":[{"t":"<?=$tb?>"}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":"<?=number_format($totalValue,2)?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"purchase_bottom_right_table balance_check",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Total","th":"b"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($totalValue,2)?>"}]}
                    ]
                }
            }]
        }
        <?php
        if(1==2){?></script><?php } 
    }
?>
