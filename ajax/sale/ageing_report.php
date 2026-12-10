<?php
    $pbStatus=$db->modulePermission(90,'bID');
    $bID    = intval($_GET['ageing_report']);
    $sType=$_GET['stype'];
    $filter_sub = intval($_GET['filter_sub']);
    $filter_by=$_GET['filter_by'];

    $q=array();
    $q[]='s.bID in('.implode(',',$pbStatus).')';
    $q[]='s.sPay < s.netAmount';
    $p_inv_id=$_GET['p_inv_id'];
    if(!empty($p_inv_id)){
        $q[]= "s.invoiceNumber='".$p_inv_id."'";
    }
    else{
        if($bID!=0){$q[]='s.bID='.$bID;}
        switch($sType){
            case "dt":
                $start  = strtotime($_GET['st']);
                $en     = strtotime($_GET['et']);
                if(empty($start)){$start =TODAY_TIME;}
                if(empty($en)){$en=TOMORROW_TIME;}
                $q[]='s.billingDate between '.$start.' and '.$en;
                $sdRange=$general->make_date($start) .' to '.$general->make_date($en);
                break;
            case 'ag':
            $ageing = intval($_GET['ageing']);
            $invTime= $general->make_future_timestamp(-$ageing,TODAY_TIME)-1;
            $q[]    = 's.billingDate<='.$invTime;
            $sdRange= 'Last '.$ageing.' days';
            break;
            default:
            $sdRange='All';
            break;
        }
        switch($filter_by){
            case 'cus_sale_one':
                $sdType='Customer ('.$erp->customerNameByID($filter_sub).')';
                $q[]= 's.cID='.$filter_sub;
                break;
            case 'sale_by_one':
                $sdType='Salesperson ('.$erp->userNameByID($filter_sub).')';
                $q[]= 's.createdBy='.$filter_sub;
                break;
            default:
                $sdType='All Customer';
                break;
        }

    }

    $sby = $_GET['sby'];
    $ord = $_GET['ord'];

    $sOrder=array(
        'sb_br'=>'b.bName',
        'sb_dt'=>'s.billingDate',
        'sb_ag'=>'s.billingDate',
        'sb_in'=>'s.invoiceNumber',
        'sb_cs'=>'c.cCompanyName',
        'sb_sl'=>'s.grandTotal',
        'sb_pb'=>'s.netAmount',
        'sb_pd'=>'s.sPay',
        'sb_du'=>'due',
        'sb_vt'=>'vatNtax',
        'sb_cb'=>'s.createdBy'
    );
    $searchOrder=$general->searchOrder($sby,$ord,$sOrder);
    $sq='where '.implode(' and ',$q);
    $query="
    select s.sID,s.invoiceNumber,s.billingDate,s.grandTotal,(s.vat+s.tax) as vatNtax, s.netAmount as total,s.sPay,(s.netAmount-s.sPay) as due,
    b.bName,
    u.uFullName,
    c.cCompanyName,c.lCode
    from ".$general->table(30)." s
    left join ".$general->table(39)." b on(b.bID=s.bID)
    left join ".$general->table(17)." u on(u.uID=s.sBy)
    left join ".$general->table(22)." c on(c.cID=s.cID)
    ".$sq.$searchOrder;
    $tSale=$db->fetchQuery($query);
    /*
    if(!empty($tSale)){

    $general->tableScrolScript();
    ?>
    <div class="report_table">
    <table class="only_show table_fixed_header">
    <thead>
    <tr>
    <th>SN</th>
    <?php
    $general->sortingTh('BRANCH','ageing_report','sb_br',$sby,$ord);
    $general->sortingTh('DATE','ageing_report','sb_dt',$sby,$ord);
    $general->sortingTh('INVOICE ID','ageing_report','sb_in',$sby,$ord);
    $general->sortingTh('AGEING','ageing_report','sb_ag',$sby,$ord);
    $general->sortingTh('CUSTOMER','ageing_report','sb_cs',$sby,$ord);
    $general->sortingTh('SALES','ageing_report','sb_sl',$sby,$ord);
    $general->sortingTh('VAT & TAX','ageing_report','sb_vt',$sby,$ord);
    $general->sortingTh('PAYABLE','ageing_report','sb_pb',$sby,$ord);
    $general->sortingTh('PAID','ageing_report','sb_pd',$sby,$ord);
    $general->sortingTh('DUE','ageing_report','sb_du',$sby,$ord);
    $general->sortingTh('CREATED BY','ageing_report','sb_cb',$sby,$ord);
    ?>
    </tr>
    </thead>
    <tbody>
    <?php
    $i=1;
    foreach($tSale as $s){
    ?>
    <tr>
    <td><?=$i++?></td>
    <td><?=$s['bName']?></td>
    <td><?=date('d/m/Y',$s['billingDate'])?></td>
    <td><?=$s['invoiceNumber']?></td>
    <td><?=$general->make_date_difference(TODAY_TIME,$s['billingDate'])?></td>
    <td><?=$s['cCompanyName']?></td>
    <td class="amount_td"><?=number_format($s['grandTotal'])?></td>
    <td class="amount_td"><?=number_format($s['vatNtax'])?></td>
    <td class="amount_td"><?=number_format($s['total'])?></td>
    <td class="amount_td"><?=number_format($s['sPay'])?></td>
    <td class="amount_td"><?=number_format($s['due'])?></td>
    <td><?=$s['uFullName']?></td>
    </tr>
    <?php
    }
    ?>
    </tbody>
    </table>
    </div>
    <?php
    }
    else{echo m(222);}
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
            "htmlSetId":"ageing_report",
            "tableClass":"only_show table_fixed_header",
            "sortingFunction":"ageing_report",
            "cSby":"<?=$sby?>",
            "cOrd":"<?=$ord?>",
            "divClass":"report_table",
            "pdfName":"Ageing & Overdue Invoice <?=$sdType?>",
            "tmeta":[
                {"title":"Ageing & Overdue Invoice"},
                {
                    "info":
                    [
                        {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                        {"t":"Range","v":"<?=$sdRange?>"},
                        {"t":"Report Type","v":"<?=$sdType?>"}
                    ]
                }
            ],
            "thead":[{
                "a":[{"t":"SL","pw":"10"}],
                "b":[{"t":"Branch","sby":"sb_br","pw":"15"}],
                "c":[{"t":"Date","sby":"sb_dt","pw":"17"}],
                "d":[{"t":"Invoice ID","sby":"sb_in","pw":"20"}],
                "e":[{"t":"Ageing","sby":"sb_ag","pw":"15","class":"amount_td"}],
                "f":[{"t":"Customer","sby":"sb_cs","pw":"auto"}],
                <?=$erp->jsonSaleSummeryCommonTH(',')?>
                "l":[{"t":"Sales By","sby":"sb_cb","pw":"20"}]
            }],
            "tbody":[
                <?php
                    $to=$erp->saleSummeryTotalArray();
                    $count=count($tSale);
                    $i=1;
                    foreach($tSale as $s){
                    ?>
                    {
                        "a":[{"t":"<?=$i?>"}],
                        "b":[{"t":"<?=$s['bName']?>"}],
                        "c":[{"t":"<?=date('d/m/Y',$s['billingDate'])?>"}],
                        "d":[{"t":"<?=$s['invoiceNumber']?>"}],
                        "e":[{"t":"<?=$general->make_date_difference(TODAY_TIME,$s['billingDate'])?>"}],
                        "f":[{"t":"<?=$s['cCompanyName']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$s['lCode']?>","trg":"b"}],
                        <?=$erp->jsonSaleSummeryCommonTD($to,$s,',')?>
                        "g":[{"t":"<?=$s['uFullName']?>"}]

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
                <?=$erp->jsonSaleSummeryTotalTD($to,',')?>
                "g":[{"t":""}]
            }],
            "total":[{
                "type":"table",
                "table":{
                    "status":1,
                    "tableClass":"table top_right",
                    "htmlSetId":"f_total",
                    "tbody":[
                        <?=$erp->jsonSaleSummeryTotal($to)?>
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
    "htmlSetId":"ageing_report",
    "message": [{"m":"<?=m(222)?>"}]
    }
    <?php
}