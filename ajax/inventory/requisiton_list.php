<?php
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    $bID    = intval($_GET['requisiton_list']);
    $pbStatus=$db->modulePermission(96,'bID');
    if(empty($start)){$start=TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $end=$en+1;
    $q=array();
    $q[]='r.requisitionDate between '.$start.' and '.$end;
    $q[]='r.bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$q[]='r.bID='.$bID;}
    $sq='where '.implode(' and ',$q);
    $query="
    select
    r.requisitionID,r.requisitionDate,r.netAmount,
    sup.supCompanyName,sup.lCode,
    u.uFullName
    from ".$general->table(73)." r
    left join ".$general->table(6)." sup on(sup.supID=r.supID)
    left join ".$general->table(17)." u on(u.uID=r.createdBy)
    ".$sq;
    //    $swllData = $db->selectAll($general->table(49),$query);
    $swllData=$db->fetchQuery($query);
    if(!empty($swllData)){
        $general->tableScrolScript();
    ?>
    <div class="report_table">
    <table class="table table-striped table-bordered table-hover only_show table_fixed_header">
        <thead>
            <tr>
                <th>SN</th>
                <th>Requesition ID </th>
                <th>Supplier</th>
                <th>A/C NO.</th>
                <th>Requisition Date</th>
                <th>Grand Total</th>
                <th>Created By</th>
                <th>View</th>
                <!--<th>Edit</th>-->
            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                foreach($swllData as $s){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$s['requisitionID']?></td>
                    <td><?=$s['supCompanyName']?></td>
                    <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$s['lCode']?>"><?=$s['lCode']?></a></td>
                    <td><?=date('d/m/Y',$s['requisitionDate'])?></td>
                    <td><?=$s['netAmount']?></td>
                    <td><?=$s['uFullName']?></td>
                    <td><a href="<?=URL?>/?print=requisition_details&requisition_id=<?=$s['requisitionID']?>" target="_blank"><img src="images/view_detailed.png" width="18" height="18" alt=""/></a></td>
                    <!--<td><a href="?module=sale_edit&sale=<?=$s['invoiceNumber']?>">Edit</a></td>-->
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    </div>
    <?php
    }
    else{
        echo m(222);
    }
?>