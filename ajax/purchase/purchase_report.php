<?php
    $pbStatus=$db->modulePermission(34,'bID');
    $dStatus=$db->permission(58,'bID');
    if(empty($pbStatus)){
        echo '<h2>Sorry ! ! You are not authorize to see this report</h2>';
    }
    else{
        $q=array();
        $q[]        = 'pur.bID in ('.implode(',',$pbStatus).')';
        $start      = strtotime($_GET['st']);
        $en         = strtotime($_GET['et']);
        $bID        = intval($_GET['pur_branch']);
        $supID      = intval($_GET['supplier_id']);
        $pur_by     = intval($_GET['pur_by']);
        $p_inv_id   = $_GET['p_inv_id'];
        if(empty($start)){$start =TODAY_TIME;}
        if(empty($en)){$en=TOMORROW_TIME;}
        if(!empty($p_inv_id)){$q[]="pur.invoiceNumber='".$p_inv_id."'";}
        else{
            $q[]='pur.orderDate between '.$start.' and '.$en;
            if($bID!=0){$q[]='pur.bID='.$bID;}
            if($supID!=0){$q[]='pur.supID='.$supID;}
            if($pur_by!=0){$q[]='pur.createdBy='.$pur_by;}
        }

        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        $sOrder=array(
            'sb_in'=>'pur.invoiceNumber',
            'sb_sin'=>'pur.supInvNo',
            'sb_id'=>'pur.orderDate',
            'sb_rd'=>'pur.receiveDate',
            'sb_br'=>'b.bName',
            'sb_sp'=>'sup.supCompanyName',
            'sb_gr'=>'pur.payableAmount',
            'sb_pd'=>'pur.purPay',
            'sb_du'=>'due',
            'sb_cb'=>'pur.createdBy'
        );
        $searchOrder=$general->searchOrder($sby,$ord,$sOrder);

        $sq='where '.implode(' and ',$q);
        $query="
        select
        pur.purID,pur.bID,pur.invoiceNumber,pur.grandTotal,pur.discount,pur.payableAmount,pur.supInvNo,pur.purPay,pur.orderDate,pur.receiveDate,pur.createdBy,
        (pur.payableAmount-pur.purPay) as due,

        b.bName,
        u.uFullName,
        sup.supCompanyName,sup.lCode
        from ".$general->table(15)." pur
        left join ".$general->table(39)." b on(b.bID=pur.bID)
        left join ".$general->table(17)." u on(u.uID=pur.createdBy)
        left join ".$general->table(6)." sup on(sup.supID=pur.supID)
        ".$sq.$searchOrder;
        $purData = $db->fetchQuery($query);
        if(!empty($purData)){
            $general->tableScrolScript();
        ?>
        <div class="report_table">
            <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table table_fixed_header">
                <thead>
                    <tr>
                        <th>SN</th>
                        <?php
                            $general->sortingTh('Invoice No'        ,'purchase_report','sb_in',$sby,$ord);
                            $general->sortingTh('Sup.Invoice'       ,'purchase_report','sb_sin',$sby,$ord);
                            $general->sortingTh('Invoice Date'      ,'purchase_report','sb_id',$sby,$ord);
                            $general->sortingTh('Receive Date'      ,'purchase_report','sb_rd',$sby,$ord,'nowrap');
                            $general->sortingTh('Branch'            ,'purchase_report','sb_br',$sby,$ord);
                            $general->sortingTh('Supplier'          ,'purchase_report','sb_sp',$sby,$ord);
                            $general->sortingTh('Grand'             ,'purchase_report','sb_gr',$sby,$ord);
                            $general->sortingTh('Paid'              ,'purchase_report','sb_pd',$sby,$ord);
                            $general->sortingTh('Due'               ,'purchase_report','sb_du',$sby,$ord);
                            $general->sortingTh('Purchase By'       ,'purchase_report','sb_cb',$sby,$ord);
                        ?>
                        <th>View</th>
                        <th>Edit</th>
                        <?php if(!empty($dStatus)){ ?><th>&nbsp;</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i=1;
                        foreach($purData as $p){
                        ?>
                        <tr id="pr_<?=$p['invoiceNumber']?>">
                            <td><?=$i++?></td>
                            <td><a href="<?=MODULE_PURCHASE_REPORT.'&p_inv='.$p['invoiceNumber']?>"><?=$p['invoiceNumber']?></a></td>
                            <td><?=$p['supInvNo']?></td>
                            <td><?=$general->make_date($p['orderDate'])?></td>
                            <td><?=$general->make_date($p['receiveDate'])?></td>
                            <td><?=$p['bName']?></td>
                            <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$p['lCode']?>"><?=$p['supCompanyName']?></a></td>
                            <td class="amount_td"><?=number_format($p['payableAmount'],2)?></td>
                            <td class="amount_td"><?=number_format($p['purPay'],2)?></td>
                            <td class="amount_td"><?=number_format($p['due'],2)?></td>
                            <td><?=$p['uFullName']?></td>
                            <td><a title="View" href="<?=URL?>/?print=purchase_details&purchase_details=<?=$p['invoiceNumber']?>" target="_blank"><img src="images/view_detailed.png" width="18" height="18" alt=""></a></td>
                            <td><a href="?module=purchase_edit&purchase=<?=$p['invoiceNumber']?>" class="btn btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td>
                        <?php if(!empty($dStatus)){ ?>
                            <td>
                                <?php
                                    if(in_array($p['bID'],$dStatus)){ ?><a href="javascript:void()" onclick="purchaseRemove('<?=$p['invoiceNumber']?>');"><img src="images/del.png"></a><?php }else{echo '&nbsp;';}
                                ?>
                            </td>
                            <?php } ?>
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
    }  
?>
