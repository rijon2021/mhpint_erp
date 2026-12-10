<?php
    $dID=intval($_GET['delivery_details']);
    $dl=$db->get_rowData($general->table(55),'dID',$dID);
    if(!empty($dl)){
//        print_r($dl);
        $dd=$db->selectAll($general->table(100),'where dID='.$dID);
    ?>
    <table class="table only_show">
        <tr>
            <th>#</th>
            <th>Invoice ID</th>
            <th>Delivery ID</th>
            <th>Product ID</th>
            <th>Part</th>
            <th>Item</th>
            <th>Delivery</th>
            <th>Select</th>
        </tr>
        <?php
            $i=1;
            foreach($dd as $d){
            ?>
            <tr class="delivery_details" id="delivery_details_<?=$dID.$d['pID']?>">
                <td><?=$i++?></td>
                <td><?=$db->get_data($general->table(30),'sID',$dl['sID'],'invoiceNumber')?></td>
                <td><?=$d['dInvoiceId']?></td>
                <td><?=$d['prdCode']?></td>
                <td><?=$d['pPartNo']?></td>
                <td><?=$d['pName']?></td>
                <td><?=$d['ddQty']?></td>
                <td><a href="javascript:void();" onclick="delivery_serial('<?=$dID?>','<?=$d['pID']?>')" >Serial</a></td>
            </tr>
            <?php
            }
        ?>
    </table>
    <?php

    }else{echo 'Invalid Delivery Select';}
?>
