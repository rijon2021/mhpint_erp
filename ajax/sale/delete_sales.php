<?php
    $sID= intval($_GET['delete_sale_details']);
    $s  = $db->get_rowData($general->table(152),'sID',$sID);
    if(empty($s)){echo '<h3>Invalid sell details request.</h3>' ;$error=__LINE__;}
    if(!isset($error)){
        $saleDetails=$db->selectAll($general->table(153),'where sID='.$sID.' group by pID','pID,sum(quantity) as quantity,sum(unitPrice) as unitPrice');
        if(!empty($saleDetails)){

        ?>
        <h5>Delete Sale Details</h5>
        <table class="table only_show">
            <tr>
                <th style="width: 3%;">SN</th>
                <th>Item Name</th>
                <th style="width: 10%;">Action By</th>
                <th style="width: 10%;">Action Time</th>
                <th style="width: 7%;">Invoice QTY</th>
                <th style="width: 10%;">Unit price</th>
                <th style="width: 10%;">Amount</th>
            </tr>
            <?php
                $i=1;
                foreach($saleDetails as $sd){
                    $pName=$erp->productNameByID($sd['pID']);
                    $pDetails=$db->selectAll($general->table(153),'where pID='.$sd['pID'].' and sID='.$sID);
                    $j=1;
                    $tRow=count($pDetails);
                    $tRow++;
                    $j=1;
                    $cUp=0;
                    foreach($pDetails as $p){
                        $cUp+=$p['unitPrice'];
                    ?>
                    <tr>
                        <?php
                            if($j==1){
                            ?>
                            <td rowspan="<?=$tRow?>"><?=$i++?></td>
                            <td rowspan="<?=$tRow?>"><?=$pName?></td>
                            <?php
                            }
                        ?>
                        <td><?=$erp->userNameByID($p['uID'])?></td>
                        <td><?=$general->make_date($p['sdTime'])?></td>
                        <td><?=$p['quantity']?></td>
                        <td><?=$p['unitPrice']?></td>
                        <td><?=$p['quantity']*$cUp?></td>
                    </tr>
                    <?php
                        $j++;
                    }
                ?>
                <tr>
                    <td colspan="2"><b>Total</b></td>
                    <td><b><?=$sd['quantity']?></b></td>
                    <td><b><?=$sd['unitPrice']?></b></td>
                    <td><b><?=$sd['quantity']*$sd['unitPrice']?></b></td>
                </tr>
                <?php
                }    
            ?>
        </table>
        <?php
        }
        else{echo '<h3>Details info not found.</h3>' ;$error=__LINE__;}
    }

?>
