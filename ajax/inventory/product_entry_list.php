<?php
    $sup_name=$_GET['product_entry_list'];
    $allCus=array();
    $fCus = array();
    if($sup_name!=''){
        $products= $db->selectAll($general->table(8),"where pName like '".$sup_name."%' order by pName asc limit 0,20",'pID,pName,pPartNo');
        if(!empty($products)){
            foreach($products as $c){
                $fCus[$c['pID']]=$c['pID'];
                $allCus[$c['pID']]=$c;
            }
        }
        $tProduct=count($fCus);
        if($tProduct<20){
            $last=20-$tProduct;
            if(!empty($fCus)){$query=' and pID not in('.implode(',',$fCus).')';}else{$query='';}
            $products = $db->selectAll($general->table(8),"where pName like '%".$sup_name."%' ".$query." order by pName asc limit 0,".$last,'pID,pName,pPartNo');
        }
        if(!empty($products)){foreach($products as $c){$allCus[$c['pID']]=$c;}}
    }
    if(!empty($allCus)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show">
        <tr>
            <th>Product name</th>
            <th>Part No</th>
        </tr>
        <?php
            foreach($allCus as $c){
            ?>
            <tr>
                <td><?=$c['pName']?></td>
                <td><?=$c['pPartNo']?></td>
            </tr>
            <?php
            }
        ?>
    </table>
    <?php
    }
    else{m(222);}
?>
