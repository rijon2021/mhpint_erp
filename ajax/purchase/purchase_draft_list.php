<?php
    $pbStatus   =$db->modulePermission(56,'bID');
    $canPost    = $db->permission(50,'bID');
    $dStatus    = $db->permission(69,'bID');
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    if(empty($start)){$start =TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $pur_by = intval($_GET['pur_by']);
    $bID = intval($_GET['pur_branch']);
    $en++;
    $q=array();
    $q[]        = 'pur.bID in ('.implode(',',$pbStatus).')';
    $q[]        = "pur.orderDate between ".$start." and ".$en;
    if($pur_by!=0){$q[]='pur.createdBy='.$pur_by;}
    if($bID!=0){$q[]='pur.bID='.$bID;}
    $sq="where ".implode(' and ',$q);
    $query="
    select
    pur.purID,pur.bID,pur.supInvNo,pur.grandTotal,pur.discount,pur.payableAmount,pur.orderDate,pur.receiveDate,
    b.bName,
    u.uFullName,
    sup.supCompanyName
    from ".$general->table(45)." pur
    left join ".$general->table(39)." b on(b.bID=pur.bID)
    left join ".$general->table(17)." u on(u.uID=pur.createdBy)
    left join ".$general->table(6)." sup on(sup.supID=pur.supID)
    ".$sq;
    $purData=$db->fetchQuery($query);
?>
<?php
    if(!empty($purData)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Sup Invoice No</th>
                <th>Invoice Date</th>
                <th>Receive Date</th>
                <th>Branch</th>
                <th>Supplier</th>
                <th>Grand</th>
                <th>Create By</th>
                <th>Edit</th>
                <?php
                    if(!empty($canPost)){
                    ?><th>Post</th><?php
                    }
                ?>
                <?php
                    if(!empty($dStatus)){
                    ?><th>Delete</th><?php
                    }
                ?>

            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                foreach($purData as $p){
                ?>
                <tr id="pur_draft_tr_<?=$p['purID']?>">
                    <td><?=$i++?></td>
                    <td><?=$p['supInvNo']?></td>
                    <td><?=$general->make_date($p['orderDate'])?></td>
                    <td><?=$general->make_date($p['receiveDate'])?></td>
                    <td><?=$p['bName']?></td>
                    <td><?=$p['supCompanyName']?></td>
                    <td class="amount_td"><?=number_format($p['payableAmount'],2)?></td>
                    <td><?=$p['uFullName']?></td>
                    <td><a href="?module=purchase&draft_no=<?=$p['purID']?>" class="btn btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td>
                    <?php
                        if(!empty($canPost)){
                        ?><td><?php
                            if(in_array($p['bID'],$canPost)){
                            ?><a id="pur_draft_btn_<?=$p['purID']?>" href="javascript:void()" onclick="purchaseDraftPost('<?=$p['purID']?>')" class="btn btn-success">POST</a><?php
                            }else{echo '&nbsp;';}
                        ?></td><?php
                        }
                    ?>
                <?php
                        if(!empty($dStatus)){
                        ?><td><?php
                            if(in_array($p['bID'],$dStatus)){
                            ?><a id="pur_draft_r_btn_<?=$p['purID']?>" href="javascript:void()" onclick="purDraftRemove('<?=$p['purID']?>')"><img src="<?=URL?>/images/del.png"></a><?php
                            }else{echo '&nbsp;';}
                        ?></td><?php
                        }
                    ?>
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    <?php
    }else{echo m(222);}
?>
