<?php
    $pbStatus=$db->modulePermission(66,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $bID            = intval($_GET['pur_branch']);
    $pur_details    = $_GET['pur_details'];
    $filter_sub     = intval($_GET['filter_sub']);

    $sq='';
    $q = ' where orderDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($pur_details=='sup_pur_am'){ $q.= ' and supID='.$filter_sub;$sdType='Supplier ('.$erp->supplierNameByID($filter_sub).')';}
    elseif($pur_details=='pur_by_am'){  $q.= ' and createdBy='.$filter_sub;$sdType='Purchase By ('.$erp->userNameByID($filter_sub).')';}
    elseif($pur_details=='pur_cat'){ $sq=' and pcID='.intval($_GET['pur_cat_name']);$sdType='Category ('.$erp->categoryNameByID(intval($_GET['pur_cat_name'])).')';}
    elseif($pur_details=='item'){ $sq=' and pID='.intval($_GET['c_i_code']);$sdType='Item ('.$erp->productNameByID(intval($_GET['c_i_code'])).')';}
    else{$sdType='Grand Details';}
    if($bID!=0){$q.= ' and bID='.$bID;}

    $allPur = $db->selectAll($general->table(15),$q,'purID,orderDate,supID');
    if(!empty($allPur)){
        $general->arrayIndexChange($allPur,'purID');
        $su=array();
        $pu=array();
        foreach($allPur as $ap){
            $pu[$ap['purID']]=$ap['purID'];
            $su[$ap['purID']]=$ap['supID'];
        }
        $sl = 'pdID,purID,bID,invoiceNumber,pcID,pPartNo,pName,invoiceQuantity,unitPrice,amount';
        $ch=array();
        //Please keep thats comment for mesurment runtime next time

        $allPurchases=$db->selectAll($general->table(105),'where purID in(select purID from '.$general->table(15).$q.')'.$sq,$sl);
        if(!empty($allPurchases)){
            /*if(!empty($allPurchases)){*/
            $br=array();
            $ct=array();
            foreach($allPurchases as $ap){
                $br[$ap['bID']]=$ap['bID'];
                if($ap['pcID']!='')$ct[$ap['pcID']]=$ap['pcID'];
            }
            $b=$db->selectAll($general->table(39),'where bID in('.implode(',',$br).')','bID,bName');
            $general->arrayIndexChange($b,'bID');
            $s=$db->selectAll($general->table(6),'where supID in('.implode(',',$su).')','supID,supCompanyName');
            $general->arrayIndexChange($s,'supID');
            $c=$db->selectAll($general->table(7),'where pcID in('.implode(',',$ct).')','pcID,pcTitle');
            $general->arrayIndexChange($c,'pcID');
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
                "htmlSetId":"pur_details_report",
                "tableClass":"only_show table_fixed_header",
                "divClass":"report_table col-lg-12",
                "pdfName":"Purchase Details <?=$sdType?>",
                "tmeta":[
                    {"title":"Purchase Details"},
                    {
                        "info":
                        [
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                            {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"},
                            {"t":"Report Type","v":"<?=$sdType?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Branch","pw":"18"}],
                    "c":[{"t":"Date","pw":"16","class":"nowrap"}],
                    "d":[{"t":"Invoice ID","pw":"24","class":"nowrap"}],
                    "e":[{"t":"Supplier","pw":"50"}],
                    "f":[{"t":"Category","pw":"20"}],
                    "g":[{"t":"Part","pw":"20"}],
                    "h":[{"t":"Item","pw":"auto"}],
                    "i":[{"t":"Qnty","class":"amount_td","pw":"20"}],
                    "j":[{"t":"Unit Price","class":"amount_td","pw":"20"}],
                    "k":[{"t":"Total","class":"amount_td","pw":"20"}]
                }],
                "tbody":[
                    <?php
                        $count=count($allPurchases);
                        $i=1;
                        $total=$tq=0;
                        //                    $general->arrayContentShow($allPurchases);
                        foreach($allPurchases as $ap){
                            $total+=$ap['amount'];
                            $tq+=$ap['invoiceQuantity'];
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$b[$ap['bID']]['bName']?>"}],
                            "c":[{"t":"<?=$general->make_date(@$allPur[$ap['purID']]['orderDate'],'d')?>"}],
                            "d":[{"t":"<?=$ap['invoiceNumber']?>"}],
                            "e":[{"t":"<?=$s[$su[$ap['purID']]]['supCompanyName']?>"}],
                            "f":[{"t":"<?=@$c[$ap['pcID']]['pcTitle']?>"}],
                            "g":[{"t":"<?=$ap['pPartNo']?>"}],
                            "h":[{"t":"<?=$ap['pName']?>"}],
                            "i":[{"t":"<?=$ap['invoiceQuantity']?>","class":"amount_td"}],
                            "j":[{"t":"<?=number_format($ap['unitPrice'],2)?>","class":"amount_td"}],
                            "k":[{"t":"<?=number_format($ap['amount'],2)?>","class":"amount_td"}]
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
                    "f":[{"t":""}],
                    "g":[{"t":""}],
                    "h":[{"t":""}],
                    "i":[{"t":"<?=$tq?>","class":"amount_td"}],
                    "j":[{"t":""}],
                    "k":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status":1,
                        "tableClass":"table top_right",
                        "htmlSetId":"f_total",
                        "tbody":[
                            {"a":[{"t":"Quantity"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=$tq?>","class":"amount_td"}]},
                            {"a":[{"t":"Total"}],"b":[{"t":"&#58"}],"c":[{"t":"<?=number_format($total,2)?>","class":"amount_td"}]}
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
        else{
        ?>
        {
        "status": "0",
        "htmlSetId":"pur_details_report",
        "message": [{"m":"<?=m(222)?>"}]
        }
        <?php
        }
    }
    else{
    ?>
    {
    "status": "0",
    "htmlSetId":"pur_details_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
    }
?>