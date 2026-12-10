<?php
    $pbStatus=$db->modulePermission(48,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    $bID    = intval($_GET['stock_transaction']);
    $tr_type= intval($_GET['tr_type']);
    $sType  = $_GET['st_type'];
    $pcID   = intval($_GET['c_cate']);
    $brID   = intval($_GET['c_brand']);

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
    if($pcID!=0&&$brID!=0){
        $productList=$db->selectAll($general->table(8),'where pcID='.$pcID,'pID');
        if(empty($productList)){
            $q[]='sl.bID=0';
            $dq[]='s_l.bID=0';
        }
        else{
            $pIDs=array();foreach($productList as $p){$pIDs[]=$p['pID'];}
            $q[]='sl.pID in('.implode(',',$pIDs).')';
            $dq[]='s_l.pID in('.implode(',',$pIDs).')';
        }

    } 
    $q[]='sl.bID in('.implode(',',$pbStatus).')';
    $dq[]='s_l.bID in('.implode(',',$pbStatus).')';
    $q[]='sl.orderDate between '.$start.' and '.$en;
    $dq[]='s_l.orderDate between '.$start.' and '.$en;
    if($bID!=0){
        $q[]='sl.bID='.$bID;
        $dq[]='s_l.bID='.$bID;
    }
    switch($tr_type){
        case PRODUCT_ST_CH_BY_SELL:             $q[]='sl.changeType='.PRODUCT_ST_CH_BY_SELL;             $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_SELL;break;
        case PRODUCT_ST_CH_BY_PURCHASE:         $q[]='sl.changeType='.PRODUCT_ST_CH_BY_PURCHASE;         $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_PURCHASE;break;
        case PRODUCT_ST_CH_BY_TRANSFER_IN:      $q[]='sl.changeType='.PRODUCT_ST_CH_BY_TRANSFER_IN;      $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_TRANSFER_IN;break;
        case PRODUCT_ST_CH_BY_TRANSFER_OUT:     $q[]='sl.changeType='.PRODUCT_ST_CH_BY_TRANSFER_OUT;     $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_TRANSFER_OUT;break;
        case PRODUCT_ST_CH_BY_SELL_RETURN:      $q[]='sl.changeType='.PRODUCT_ST_CH_BY_SELL_RETURN;      $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_SELL_RETURN;break;
        case PRODUCT_ST_CH_BY_PURCHASE_RETURN:  $q[]='sl.changeType='.PRODUCT_ST_CH_BY_PURCHASE_RETURN;  $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_PURCHASE_RETURN;break;
        case PRODUCT_ST_CH_BY_SELL_EDIT:        $q[]='sl.changeType='.PRODUCT_ST_CH_BY_SELL_EDIT;        $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_SELL_EDIT;break;
        case PRODUCT_ST_CH_BY_PURCHASE_EDIT:    $q[]='sl.changeType='.PRODUCT_ST_CH_BY_PURCHASE_EDIT;    $dq[]='s_l.changeType='.PRODUCT_ST_CH_BY_PURCHASE_EDIT;break;
    }
    $sq='where '.implode(' and ',$q);
    $dq=implode(' and ',$dq);

    if($sType=='d'){
        $gb=',b.bID';
        $g_b='and s_l.bID=sl.bID';
    }else{
        $gb='';
        $g_b='';
    }
    
    $q[]="p.pID!=''";
    $dqIn="(select COALESCE(SUM(s_l.changeStock),0) from  stock_log s_l where s_l.changeStock>0 and s_l.pID=sl.pID ".$g_b." and ".$dq.")";
    $dqOut="(select COALESCE(SUM(s_l.changeStock),0) from  stock_log s_l where s_l.changeStock<0 and s_l.pID=sl.pID ".$g_b."  and ".$dq.")";
    //if(!empty($q)){$sq='where '.implode(' and ',$q);}else{$sq='';}


    $sby = $_GET['sby'];
    $ord = $_GET['ord'];
    $sOrder=array(
        'sb_br'=>'b.bName',
        'sb_bn'=>'p.brTitle',
        'sb_ct'=>'p.pcTitle',
        'sb_pi'=>'p.prdCode',
        'sb_pr'=>'p.pPartNo',
        'sb_pi'=>'p.pName',
        'sb_si'=>'stockIn',
        'sb_so'=>'stockOut'
    );
    $searchOrder=$general->searchOrder($sby,$ord,$sOrder);


    $query="
    select
    p.pID,p.brTitle,p.pcTitle,p.pPartNo,p.prdCode,p.pName,
    b.bName,
    ".$dqIn." as stockIn, ".$dqOut." as stockOut
    from stock_log sl 
    left join v_productlist p on(p.pID=sl.pID)
    left join branch b on(b.bID=sl.bID)
    ".$sq."
    group by sl.pID".$gb.$searchOrder;
    $valuation=$db->fetchQuery($query);
    //    $general->tableScrolScript();
    if(!empty($valuation)){
//        $general->arrayContentShow($valuation);
        if(1==2){ ?><script type="text/javascript">var d= <?php }
        ?>
        {
            "status":1,
            "message":"",
            "fixedHeader":"",
            "upMainJson":"Yes",
            "htmlSetId":"stock_transaction",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"stock_transaction",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "divClass":"report_table",
            "pdfType":"cell",
            "tmeta":[
                {"title":"Stock Transaction"},
                {
                    "info":
                    [
                        {"t":"Date Range","v":"<?=$general->make_date($start).' to '.$general->make_date($en)?>"}
                    ]
                }
            ],
            <?php
                $col=0;
            ?>
            "thead":[{
                "<?=$col++?>":[{"t":"SL","sby":"sb_br","pw":"6"}],
                <?php if($sType=='d'){ ?>"<?=$col++?>":[{"t":"Branch","sby":"sb_br","pw":"20"}],<?php }?>
                "<?=$col++?>":[{"t":"Brand","sby":"sb_bn","pw":"30"}],
                "<?=$col++?>":[{"t":"Category","sby":"sb_ct","pw":"30"}],
                "<?=$col++?>":[{"t":"Id","sby":"sb_pi","pw":"20"}],
                "<?=$col++?>":[{"t":"Pack Size","sby":"sb_pr","pw":"30"}],
                "<?=$col++?>":[{"t":"Item","sby":"sb_pi","pw":"auto"}],
                "<?=$col++?>":[{"t":"Stock In","sby":"sb_si","pw":"20","class":"amount_td"}],
                "<?=$col++?>":[{"t":"Stock Out","sby":"sb_so","pw":"20","class":"amount_td"}]
            }],
            "tbody":[
                <?php
                    $tIn=$tOut=0;
                    $count=count($valuation);
                    $i=1;
                    foreach($valuation as $p){
                        $tIn+=$p['stockIn'];
                        $tOut+=$p['stockOut'];
                        $col=0;
                    ?>
                    {   
                        "<?=$col++?>":[{"t":"<?=$i?>"}],
                        <?php if($sType=='d'){ ?>"<?=$col++?>":[{"t":"<?=$p['bName']?>"}],<?php }?>
                        "<?=$col++?>":[{"t":"<?=$p['brTitle']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['pcTitle']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['prdCode']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['pPartNo']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['pName']?>"}],
                        "<?=$col++?>":[{"t":"<?=$p['stockIn']?>"}],
                        "<?=$col++?>":[{"t":"<?=-($p['stockOut'])?>"}]
                    }
                    <?php
                        if($i<$count){echo ',';}
                        $i++;
                    }
                    $col=0;
                ?>
            ],
            "tfoot":[{
                "<?=$col++?>":[{"t":""}],
                <?php if($sType=='d'){ ?>"<?=$col++?>":[{"t":""}],<?php }?>
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":""}],
                "<?=$col++?>":[{"t":"TOTAL"}],
                "<?=$col++?>":[{"t":"<?=$tIn?>"}],
                "<?=$col++?>":[{"t":"<?=-($tOut)?>"}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"purchase_bottom_right_table balance_check",
                    "htmlSetId":"f_total",
                    "tbody":[
                        {"a":[{"t":"Stock In"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tIn?>"}]},
                        {"a":[{"t":"Stock Out"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tOut?>"}]}
                    ]
                }
            }]
        }
        <?php 
        if(1==2){?></script><?php } 
    }else{
            ?>
            {
            "status": "0",
            "htmlSetId":"stock_transaction",
            "message": [{"m":"<?=m(222)?>"}]
            }
            <?php
            }
