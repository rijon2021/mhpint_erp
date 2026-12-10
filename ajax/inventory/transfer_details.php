<?php
    $ptrID=intval($_GET['transfer_details']);
    $ptr=$db->get_rowData($general->table(42),'ptrID',$ptrID);
    if(!empty($ptr)){
        //        echo'<br>';echo'<br>';echo'<br>';   
        $query="
        select
        td.quantity,td.remarks,
        p.pcTitle,p.prdCode,p.pPartNo,p.pName
        from ".$general->table(43)." td
        left join ".$general->table(101)." p on(p.pID=td.pID)
        where td.ptrID=".$ptrID."
        ";
        //        $productList = $db->selectAll($general->table(43),'where ptrID='.$ptrID);
        $productList = $db->fetchQuery($query);
        //        $pr=array(); foreach($productList as $pl){$pr[$pl['pID']]=$pl['pID'];}
        //        $p=$db->selectAll($general->table(101),'where pID in('.implode(',',$pr).')','pID,pPartNo,pcTitle,prdCode,pName');
        //        $general->arrayIndexChange($p,'pID');
    ?>
    <table class="table table-striped only_show">
        <tr>
            <th>Category</th>
            <th>ProductId</th>
            <th>Part</th>
            <th>Item</th>
            <th>Qnty</th>
            <th>Remarks</th>
        </tr>
        <?php
            foreach($productList as $p){
            ?>
            <tr>
                <td><?=$p['pcTitle']?></td>
                <td><?=$p['prdCode']?></td>
                <td><?=$p['pPartNo']?></td>
                <td><?=$p['pName']?></td>
                <td><?=$p['quantity']?></td>
                <td><?=$p['remarks']?></td>
            </tr>
            <?php
            }
        ?>
    </table>
    <?php
    }
    else{
        SetMessage(63,'Transfer list');
    }
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
