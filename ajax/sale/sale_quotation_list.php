<?php
    $pbStatus=$db->modulePermission(59,'bID');
    $eStatus=$db->permission(76,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    $bID    = intval($_GET['sale_quotation_list']);
    if(empty($start)){$start=TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $end=$en+1;
    $query= 'where deliveryDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$query.= ' and bID='.$bID;}
    $swllData = $db->selectAll($general->table(49),$query);
    if(!empty($swllData)){
    ?>
    <table class="only_show">
        <thead>
            <tr>
                <th>SN</th>
                <th>Quotation ID </th>
                <th>Company</th>
                <th>A/C NO.</th>
                <th>Delivery Date</th>
                <th>Bill Amount</th>
                <th>Comm.</th>
                <th>Grand Total</th>
                <th>Created By</th>
                <th>View</th>
                <th>Delete</th>
                <!--<th>Edit</th>-->
            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                foreach($swllData as $s){
                    $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
                ?>
                <tr id="sl_<?=$s['quotationID']?>">
                    <td><?=$i++?></td>
                    <td><?=$s['quotationID']?></td>
                    <td><?=$c['cCompanyName']?></td>
                    <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$c['lCode']?>"><?=$c['lCode']?></a></td>
                    <td><?=date('d/m/Y',$s['deliveryDate'])?></td>
                    <td><?=$s['total']?></td>
                    <td><?=$s['discount']?></td>
                    <td><?=$s['netAmount']?></td>
                    <td><?=$erp->userNameByID($s['createdBy'])?></td>
                    <td><a href="<?=URL?>/?print=quotation_details&quotation_id=<?=$s['quotationID']?>" target="_blank"><img src="images/view_detailed.png" width="18" height="18" alt=""/></a></td>
                <td><a href="javascript:void()" onclick="sale_quotation_Remove('<?=$s['quotationID']?>');">
                <img src="images/del.png"></a></td>
                    <!--<td><a href="?module=sale_edit&sale=<?=$s['invoiceNumber']?>">Edit</a></td>-->
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    <?php
    }
    else{echo m(222);}
?>
