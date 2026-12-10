<?php
    $purID= intval($_GET['edit_purchas_details']);
    $pur  = $db->get_rowData($general->table(15),'purID',$purID);
    if(empty($pur)){echo '<h3>Invalid purchas edit details request.</h3>' ;$error=__LINE__;}
    if(!isset($error)){
        $purDetails=$db->selectAll($general->table(16),'where purID='.$purID.' group by pID','pID,sum(invoiceQuantity) as invoiceQuantity,sum(unitPrice) as unitPrice');
        if(!empty($purDetails)){

        ?>
        <h5>Edit Details</h5>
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
                foreach($purDetails as $purd){
                    $pName=$erp->productNameByID($purd['pID']);
                    $pDetails=$db->selectAll($general->table(16),'where pID='.$purd['pID'].' and purID='.$purID);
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
                        <td><?=$general->make_date($p['pdTime'])?></td>
                        <td class="amount_td"><?=$p['invoiceQuantity']?></td>
                        <td class="amount_td"><?=$p['unitPrice']?></td>
                        <td class="amount_td"><?=$p['invoiceQuantity']*$cUp?></td>
                    </tr>
                    <?php
                        $j++;
                    }
                ?>
                <tr>
                    <td colspan="2"><b>Total</b></td>
                    <td class="amount_td"><b><?=$purd['invoiceQuantity']?></b></td>
                    <td class="amount_td"><b><?=$purd['unitPrice']?></b></td>
                    <td class="amount_td"><b><?=$purd['invoiceQuantity']*$purd['unitPrice']?></b></td>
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
