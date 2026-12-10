<?php
    $sby='';
    $ord='';
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    else{
        $en=$general->make_future_timestamp(1,$en);
        $en=date('d-m-Y',$en);
        $en=strtotime($en);
        $en--;
    }

    $bID        = intval($_GET['branch']);
    $pID        = intval($_GET['item_statment']);
    if($bID!=0){$q=' and l.bID='.$bID;$tq=' and bID='.$bID;}else{$q='';$tq='';}
    $stStock = $db->selectAll($general->table(33),'where orderDate <'.$start.$tq.' and pID='.$pID.' order by orderDate asc','sum(changeStock) as stock');
    $bal=intval($stStock[0]['stock']);

    $searchOrder='';
    $sby = $_GET['sby'];
    $ord = $_GET['ord'];   
    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
    if($sby=='sb_br'){$searchOrder = ' order by b.bName '.$orderBy;}
    elseif($sby=='sb_dt'){$searchOrder = ' order by l.orderDate '.$orderBy;}
    elseif($sby=='sb_ri'){$searchOrder = ' order by l.refID  '.$orderBy;}
    elseif($sby=='sb_si'){$searchOrder = ' order by l.changeStock '.$orderBy;}
    elseif($sby=='sb_su'){$searchOrder = ' order by l.changeStock '.$orderBy;}
    
    elseif($sby=='sb_vi'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
    elseif($sby=='sb_vc'){$searchOrder = ' order by s.netAmount '.$orderBy;}
    elseif($sby=='sb_ba'){$searchOrder = ' order by gross '.$orderBy;}
    elseif($sby=='sb_pb'){$searchOrder = ' order by ptg '.$orderBy;}


    $query="
    SELECT
    b.bName,
    l.changeStock,l.orderDate,l.changeType,l.changeStock,l.refID 
    FROM ".$general->table(33)." l
    left join ".$general->table(39)." b on(b.bID=l.bID)
    where l.orderDate between ".$start." and ".$en.$q." and l.pID=".$pID.$searchOrder;
    
    /*"
    order by l.entryTime,l.pslID asc
    ".*/
    $stockLog=$db->fetchQuery($query);
    if(1==2){ ?><script type="text/javascript"> var d=<?php }
    ?>
    {
        "status":1,
        "message":"",
        "fixedHeader":"",
        "upMainJson":"Yes",
        "htmlSetId":"item_statment",
        "cSby":"<?=$sby?>",
        "cOrd":"<?=$ord?>",
        "tableClass":"only_show table_fixed_header",
        "sortingFunction":"item_statment",
        "divClass":"report_table",
        "pdfType":"cell",
        "tmeta":[
            {"title":"Profit Details"},
            {
                "info":
                [
                    {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):"All"?>"},
                    {"t":"Range","v":"<?=$general->make_date($start) .' to '.$general->make_date($en)?>"}
                ]
            }
        ],
        "thead":[{
            "a":[{"t":"Branch","sby":"sb_br","pw":"15"}],
            "b":[{"t":"Date","sby":"sb_dt","pw":"25"}],
            "c":[{"t":"Voucher ID","pw":"20"}],
            "d":[{"t":"Voucher","pw":"26"}],
            "e":[{"t":"Ref. ID","sby":"sb_ri","pw":"16"}],
            "f":[{"t":"Particulas","sby":"sb_pt","pw":"auto"}],
            "g":[{"t":"Stock In","sby":"sb_si","pw":"20","class":"amount_td"}],
            "h":[{"t":"Stock Out","sby":"sb_su","pw":"20","class":"amount_td"}],
            "i":[{"t":"Balance","pw":"20","class":"amount_td"}],
            "j":[{"t":"Post By","pw":"20"}]
        }],
        "tbody":[
            {
                "a":[{"t":""}],
                "b":[{"t":"<?=$general->make_date($start)?>"}],
                "c":[{"t":""}],
                "d":[{"t":"Opening"}],
                "e":[{"t":""}],
                "f":[{"t":""}],
                "g":[{"t":""}],
                "h":[{"t":""}],
                "i":[{"t":"<?=$bal?>"}],
                "j":[{"t":""}]
            }
            <?php
                foreach($stockLog as $sl){
                    $bal+=$sl['changeStock'];
                    $particul='';
                    $voucher='';
                    $chType=$sl['changeType'];
                    if($chType==PRODUCT_ST_CH_BY_PURCHASE_RETURN||$chType==PRODUCT_STOCK_OUT||$chType==PRODUCT_ST_CH_BY_RESERVE_IN){
                        $stockIn='&nbsp;';
                        $stockOut=-$sl['changeStock'];
                    }
                    else{
                        $stockIn=$sl['changeStock'];
                        $stockOut='0';
                    }

                    if($chType==PRODUCT_ST_CH_BY_PURCHASE){
                        $pur=$db->get_rowData($general->table(15),'purID',$sl['refID']);
                        $invoiceNo=$pur['invoiceNumber'];
                        $postBy = $erp->userNameByID($pur['createdBy']);
                        $particul='Supplier: '.$erp->supplierNameByID($pur['supID']);
                        $voucher = 'Purchase';
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_SELL){
                        $sale=$db->get_rowData($general->table(30),'sID',$sl['refID']);
                        $invoiceNo=$sale['invoiceNumber'];
                        $postBy = $erp->userNameByID($sale['createdBy']);
                        $particul='Customer: '.$erp->customerNameByID($sale['cID']);
                        $voucher='Sale';
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_TRANSFER_OUT){
                        $transfer=$db->get_rowData($general->table(42),'ptrID',$sl['refID']);
                        $invoiceNo=$transfer['voucherID'];
                        $postBy = $erp->userNameByID($transfer['createdBy']);
                        $particul=$erp->branchNameByID($transfer['ptrFbID']).' To '.$erp->branchNameByID($transfer['ptrTbID']);
                        $voucher='Transfer out';
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_TRANSFER_IN){
                        $transfer=$db->get_rowData($general->table(42),'ptrID',$sl['refID']);
                        $invoiceNo=$transfer['voucherID'];
                        $postBy = $erp->userNameByID($transfer['createdBy']);
                        $particul=$erp->branchNameByID($transfer['ptrFbID']).' To '.$erp->branchNameByID($transfer['ptrTbID']);
                        $voucher='Transfer in';
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_PURCHASE_EDIT){
                        $pur=$db->get_rowData($general->table(15),'purID',$sl['refID']);
                        $invoiceNo=$pur['invoiceNumber'];
                        $voucher='Purchase Edit';
                        $postBy = $erp->userNameByID($pur['createdBy']);
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_PURCHASE_RETURN){
                        $pRet=$db->get_rowData($general->table(38),'prID',$sl['refID']);
                        $pur=$db->get_rowData($general->table(15),'purID',$pRet['purID']);
                        $invoiceNo=$pur['invoiceNumber'];
                        $voucher='Purchase Return';
                        $postBy = $erp->userNameByID($pur['createdBy']);
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_SELL_RETURN){
                        $sRet=$db->get_rowData($general->table(34),'srID',$sl['refID']);
                        $sale=$db->get_rowData($general->table(30),'sID',$sRet['sID']);
                        $invoiceNo=$sale['invoiceNumber'];
                        $voucher='Salse Return';
                        $postBy = $erp->userNameByID($sale['createdBy']);
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_SELL_EDIT){
                        $sale=$db->get_rowData($general->table(30),'sID',$sl['refID']);
                        $invoiceNo=$sale['invoiceNumber'];
                        $voucher='Salse Edit';
                        $postBy = $erp->userNameByID($sale['createdBy']);
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_TRANSFER_OUT_EDIT){
                        $transfer=$db->get_rowData($general->table(42),'ptrID',$sl['refID']);
                        $invoiceNo=$transfer['voucherID'];
                        $postBy = $erp->userNameByID($transfer['createdBy']);
                        $particul=$erp->branchNameByID($transfer['ptrFbID']).' To '.$erp->branchNameByID($transfer['ptrTbID']);
                        $voucher='Transfer out edit.';
                    }
                    elseif($chType==PRODUCT_ST_CH_BY_TRANSFER_IN_EDIT){
                        $transfer=$db->get_rowData($general->table(42),'ptrID',$sl['refID']);
                        $invoiceNo=$transfer['voucherID'];
                        $postBy = $erp->userNameByID($transfer['createdBy']);
                        $particul=$erp->branchNameByID($transfer['ptrFbID']).' To '.$erp->branchNameByID($transfer['ptrTbID']);
                        $voucher='Transfer in edit.';
                    }
                    elseif($chType==PRODUCT_STOCK_IN){
                        $adjust=$db->get_rowData($general->table(9),'anID',$sl['refID']);
                        $invoiceNo=$adjust['voucherID'];
                        $postBy = $erp->userNameByID($adjust['createdBy']);
                        $particul=$adjust['anRemarks'];
                        $voucher='Adjust IN';
                    }
                    elseif($chType==PRODUCT_STOCK_OUT){
                        $adjust=$db->get_rowData($general->table(9),'anID',$sl['refID']);
                        $invoiceNo=$adjust['voucherID'];
                        $postBy = $erp->userNameByID($adjust['createdBy']);
                        $particul=$adjust['anRemarks'];
                        $voucher='Adjust OUT';
                    }
                    else{
                        $invoiceNo='<b>Unknown</b>';
                        //                                        $invoiceNo='<b>Unknown</b>'.$chType;
                        $postBy=implode(',',$sl);
                    }

                    if($sl['changeStock']<0){
                        $stockIn=0;
                        $stockOut=-$sl['changeStock'];   
                    }
                    else{
                        $stockIn=$sl['changeStock'];
                        $stockOut=0;
                    }
                ?>
                ,
                {
                    "a":[{"t":"<?=$sl['bName']?>"}],
                    "b":[{"t":"<?=$general->make_date($sl['orderDate'])?>"}],
                    "c":[{"t":""}],
                    "d":[{"t":"<?=$invoiceNo?>"}],
                    "e":[{"t":"<?=$voucher?>"}],
                    "f":[{"t":"<?=$particul?>"}],
                    "g":[{"t":"<?=$stockIn?>"}],
                    "h":[{"t":"<?=$stockOut?>"}],
                    "i":[{"t":"<?=$bal?>"}],
                    "j":[{"t":"<?=$postBy?>"}]
                }
                <?php
                }
            ?>
    ]}
    <?php
    if(1==2){ ?></script><?php }
?>