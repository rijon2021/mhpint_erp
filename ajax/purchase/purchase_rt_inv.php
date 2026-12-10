<?php
$pbStatus=$db->modulePermission(89,'bID');
    $bID    =intval($_GET['purchase_rt_inv']);
        $p_inv_id=$_GET['p_inv_id'];
        if(empty($p_inv_id)){
            $start  = strtotime($_GET['st']);
            $en     = strtotime($_GET['et']);
            if(empty($start)){$start =TODAY_TIME;}
            if(empty($en)){$en=TODAY_TIME;}

            $en=$general->make_future_timestamp(1,$en);
            $en--;
            $query='where  createdOn between '.$start.' and '.$en;
        }
        else{
            $query= "where invoiceNumber='".$p_inv_id."'";
        }
        
        $swllData = $db->selectAll($general->table(38),$query);
        if(!empty($swllData)){
            $purIDs=array();foreach($swllData as $sw){$purIDs[$sw['purID']]=$sw['purID'];}
            $query='where purID in ('.implode(',',$purIDs).')';
            if($bID!=0){$query.=' and bID='.$bID;}
            $query.=' and bID in('.implode(',',$pbStatus).')';
            $purs=$db->selectAll($general->table(15),$query);
            $general->arrayIndexChange($purs,'purID');
//            print_r($purs);
            $supIDs=array();foreach($purs as $sw){$supIDs[$sw['supID']]=$sw['supID'];}
            $general->tableScrolScript();
            $suppliers=$db->selectAll($general->table(6),'where supID in ('.implode(',',$supIDs).')');
            $general->arrayIndexChange($suppliers,'supID');
        ?>
        <table class="table table-striped table-bordered table-hover only_show table_fixed_header">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Invoice No</th>
                    <th>Purchase Invoice No</th>
                    <th>Company</th>
                    <th>Invoice Date</th>
                    <th>Return Date</th>
                    <th>View</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $i=1;
                    foreach($swllData as $s){
                    ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=$s['invoiceNumber']?></td>
                        <td><?=$purs[$s['purID']]['invoiceNumber']?></td>
                        <td><?=$suppliers[$purs[$s['purID']]['supID']]['supCompanyName']?></td>
                        <td><?=date('d/m/Y',$purs[$s['purID']]['orderDate'])?></td>
                        <td><?=date('d/m/Y',$s['createdOn'])?></td>
                        <td><a href="<?=URL?>/?print=purchase_return_invoice&purchase_return_invoice=<?=$s['invoiceNumber']?>" target="_blank"><img src="images/view_detailed.png" alt=""></a></td>
                    </tr>
                    <?php
                    }
                ?>
            </tbody>
        </table>
        <?php
        }else{echo m(222);}
?>
