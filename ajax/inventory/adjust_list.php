<?php
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start=TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $end=$en+1;

    $adjData = $db->selectAll($general->table(110),'where  orderDate between '.$start.' and '.$end);
    if(!empty($adjData)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show">
        <thead>
            <tr>
                <th style="width: 30px;">SN</th>
                <th>Branch</th>
                <th style="width: 100px;">Date</th>
                <th>Voucher</th>
                <th>Item</th>
                <th>Remarks</th>
                <th style="width: 60px;">Stock in</th>
                <th style="width: 60px;">Stock out</th>
            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                foreach($adjData as $a){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$a['bName']?></td>
                    <td><?=$general->make_date($a['orderDate'])?></td>
                    <td><?=$a['voucherID']?></td>
                    <td><?=$a['pName']?></td>
                    <td><?=$a['anRemarks']?></td>
                    <?php
                        if($a['anMode']==PRODUCT_STOCK_IN){
                        ?>
                        <td><?=$a['changeStock']?></td>
                        <td>0</td>
                        <?php
                        }
                        else{
                        ?>
                        <td>0</td>
                        <td><?=-$a['changeStock']?></td>
                        <?php
                        }
                    ?>
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    <?php
    }
    else{
        echo 'Any data not found';
    }
?>
