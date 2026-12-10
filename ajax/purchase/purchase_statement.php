<?php
    $pbStatus   =$db->modulePermission(56,'bID');
    $canPost    = $db->permission(50,'bID');
    $dStatus    = $db->permission(69,'bID');
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    if(empty($start)){$start =TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $pur_sup = intval($_GET['pur_sup']);
    $bID = intval($_GET['pur_branch']);
    $en++;

    $query='SELECT DISTINCT pID FROM '.$general->table(16);
    $products=$db->fetchQuery($query);

    $grandTotal=0;
    foreach($products as $p){
        $total=0;
        $pro_name=$db->get_rowData($general->table(8),'pID',$p['pID']);
        $q=array();
        $q[]        = 'pur.bID in ('.implode(',',$pbStatus).')';
        $q[]        = "orderDate between ".$start." and ".$en;
        if($pur_sup!=0){$q[]='pu.supID='.$pur_sup;}
        if($bID!=0){$q[]='pu.bID='.$bID;}
        $q[]= 'pd.pID='.$p['pID'];
        $sq="where ".implode(' and ',$q);
        $query='SELECT 
        pur.pdID,pur.purID,pur.bID,pur.pPartNo,pur.pName,
        sum(pur.invoiceQuantity) as invoiceQuantity,sum(pur.unitPrice) as unitPrice,
        sum(pur.amount)as amount,pur.orderDate 
        FROM ' 
        .$general->table(105).' pur
        left join '.$general->table(16).' pd on(pd.purID=pur.purID)
        where pur.purID in(select purID from '.$general->table(15).' pu '.$sq.') group by pur.orderDate';
        $statement=$db->fetchQuery($query); 
        if(!empty($statement)){
        ?>
        <p style="font-weight: bold;margin-top:20px ;">Product : <?=$pro_name['pName']?></p>
        <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Date</th>
                    <th class="amount_td">Quantity</th>
                    <th class="amount_td">Rate</th>
                    <th class="amount_td">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $i=1;
                    $total=0;
                    foreach($statement as $st){
                        $total=$total+$st['amount'];
                    ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=$general->make_date($st['orderDate'])?></td>
                        <td class="amount_td"><?=$st['invoiceQuantity']?></td>
                        <td class="amount_td"><?=$st['unitPrice']?></td>
                        <td class="amount_td"><?=$st['amount']?></td>
                    </tr>
                    <?php
                    }
                    $i=1;
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="amount_td">Total=</td>
                    <td><?=number_format($total,2)?></td>
                </tr>
            </tfoot>
        </table>
        <?php
            $grandTotal=$grandTotal+$total;
        }
    }

?>
<br><br>
<?php
    if($grandTotal>0){
    ?>
    <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table">
        <tfoot>
            <tr>
                <td class="amount_td" style="width: 740px;">Grand Total=</td>
                <td><?=number_format($grandTotal,2)?></td>
            </tr>
        </tfoot>
    </table>
    <?php
    }
?>
    