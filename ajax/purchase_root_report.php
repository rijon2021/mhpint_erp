<?php
    $purData = $db->selectAll($general->table(15),'where cID='.USER_BID.' and  orderDate between '.$start.' and '.$end,'','d');
    if(!empty($purData)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show">
        <thead>
            <tr>
                <th>SN</th>
                <th>Invoice No</th>
                <th>Supplier</th>
                <th>Bill Total</th>
                <th>Discount</th>
                <th>Net Payable</th>
                <th>Purchase Date</th>
                <th>Created By</th>
                <th>View Details</th>
            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                foreach($purData as $p){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$p['invoiceNumber']?></td>
                    <td><?=$erp->supplierNameByID($p['supID'])?></td>
                    <td><?=$p['grandTotal']?></td>
                    <td><?=$p['discount']?></td>
                    <td><?=$p['payableAmount']?></td>
                    <td><?=$general->make_date($p['orderDate'])?></td>
                    <td><?=$erp->userNameByID($p['createdBy'])?></td>
                    <td><a href="javascript:void()"  onclick="TINY.box.show({iframe:'<?=URL?>/?purchase_details=<?=$p['purID']?>',boxid:'frameless',width:850,height:500,fixed:false,maskid:'bluemask',maskopacity:40,closejs:function(){closeJS()}})">Details</a></td>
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
