<?php
    $uID = intval($_GET['filter_sub']);
    $q.= ' and sBy='.$uID.' and bID in('.implode(',',$pbStatus).')';
    $pInvoices = $db->selectAll($general->table(30),$q,'sID');
    $pis=array();
    foreach($pInvoices as $pi){$pis[]=$pi['sID'];}    
    $q = 'where s.billingDate between '.$start.' and '.$en;
    $q.= ' and s.sBy='.$uID.' and s.bID in('.implode(',',$pbStatus).')';
    $lq=' group by s.invoiceNumber';
    //    $lq.= ' group by pID';
    $sl = 'c.cCompanyName,s.bID,s.invoiceNumber,s.billingDate,s.cID,s.grandTotal,sum(s.vat+s.tax) as vatNtax,s.netAmount as total,s.sPay,(s.netAmount-s.sPay) as due,s.sRepBy as uID';
    if(!empty($pis)){

        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}

        if($sby=='sb_sl'){$searchOrder = ' order by sum(s.grandTotal) '.$orderBy;}
        elseif($sby=='sb_vt'){$searchOrder = ' order by sum(s.vat+s.tax) '.$orderBy;}
        elseif($sby=='sb_cu'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by sum(s.netAmount) '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by sum(s.sPay) '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        else{$searchOrder='';}
        
        $query='
        select
        '.$sl.'
        from '.$general->table(30).' s
        left join '.$general->table(22).' c on(c.cID=s.cID)
        '.$q.$lq.$searchOrder;
        
       $tSale=$db->fetchQuery($query);
 
        //$tSale=$db->selectAll($general->table(30),$q.$lq.$searchOrder,$sl);
        $general->arrayIndexChange($pInvoices,'sID');
    }else{$tSale=array();}
    $branchs=$db->selectAll($general->table(39),'','bID,bName');
    $general->arrayIndexChange($branchs,'bID');
    $s=array();
    $pu=array();
    if(!empty($tSale)){
        foreach($tSale as $ap){
            $s[]=$ap['cID'];
            $pu[]=$ap['uID'];
        }
        $sup=$db->selectAll($general->table(22),'where cID in('.implode(',',$s).')');
        $general->arrayIndexChange($sup,'cID');
        $u=$db->selectAll($general->table(17),'where uID in('.implode(',',$pu).')');
        $general->arrayIndexChange($u,'uID');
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
            "pdfName":"Sales Summery All Salespersons (Sale Amount)",
            "tmeta":[
                {"title":"Sales Summery"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                        {"t":"Report Type","v":"All Salespersons (Sale Amount)"},
                        {"t":"Salesperson","v":"<?=$erp->userNameByID($filter_sub)?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"6","class":"no"}],
                "b":[{"t":"Branch","pw":"16","class":"no"}],
                "c":[{"t":"Invoice ID","sby":"sb_in","pw":"24","class":"no"}],
                "d":[{"t":"Invoice Date","sby":"sb_dt","pw":"17","class":"no"}],
                "e":[{"t":"Customer","sby":"sb_cu","pw":"auto","class":"no"}],
                <?=$erp->jsonSaleSummeryCommonTH(',')?>
                "f":[{"t":"Sales By","pw":"16","class":"no"}]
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
                        "b":[{"t":"<?=$branchs[$ap['bID']]['bName']?>"}],
                        "c":[{"t":"<?=$ap['invoiceNumber']?>"}],
                        "d":[{"t":"<?=$general->make_date($ap['billingDate'],'d')?>"}],
                        "e":[{"t":"<?=$sup[$ap['cID']]['cCompanyName']?>"}],
                        <?=$erp->jsonSaleSummeryCommonTD($to,$ap,',')?>
                        "f":[{"t":"<?=$u[$ap['uID']]['uFullName']?>"}]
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
                <?=$erp->jsonSaleSummeryTotalTD($to,',')?>
                "f":[{"t":""}]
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