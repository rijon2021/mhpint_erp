<?php
    $sID = intval($_GET['delivery_sale_details']);
    $s = $db->get_rowData($general->table(30),'sID',$sID);
    if(empty($s)){
        $error='Invalid sell ' ;
    }
    //    $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
    //    $cInfo = $db->get_rowData($general->table(2),'id',1);
    $products = $db->selectAll($general->table(106),'where sID='.$sID);
?>
<table class="table table-striped table-bordered table-hover only_show">
    <tr>
        <th>Item</th>
        <th>Qnty</th>
        <th>Delivery</th>
        <th>Status</th>
    </tr>
    <?php
        foreach($products as $p){
            ?>
            <tr>
            <td><?=$p['pName']?></td>
            <td><?=$p['quantity']?></td>
            <td>-</td>
            <td>-</td>
            </tr>
            <?php
        }
    ?>
</table>