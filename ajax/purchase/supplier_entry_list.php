<?php
    $sup_name=$_GET['supplier_entry_list'];
    $bID=intval($_GET['acc_branch']);
    $b=$erp->branchInfoByID($bID);
    if(!empty($b)){
            $allCus=array();
            $fCus = array();
            if($sup_name!=''){
                $suppliers = $db->selectAll($general->table(6),"where supCompanyName like '".$sup_name."%' and bID=".$bID." order by supCompanyName asc",'supID,supCompanyName,supAddress');
                if(!empty($suppliers)){
                    foreach($suppliers as $c){
                        $fCus[$c['supID']]=$c['supID'];
                        $allCus[$c['supID']]=$c;
                    }
                }
                if(!empty($fCus)){$query=' and supID not in('.implode(',',$fCus).')';}else{$query='';}
                $suppliers = $db->selectAll($general->table(6),"where supCompanyName like '%".$sup_name."%' ".$query." order by supCompanyName asc",'supID,supCompanyName,supAddress');
                if(!empty($suppliers)){foreach($suppliers as $c){$allCus[$c['supID']]=$c;}}
            }
            if(!empty($allCus)){
            ?>
            <table class="table table-striped table-bordered table-hover only_show">
                <tr>
                    <th>Company name</th>
                    <th>Address</th>
                </tr>
                <?php
                    foreach($allCus as $c){
                    ?>
                    <tr>
                        <td><?=$c['supCompanyName']?></td>
                        <td><?=$c['supAddress']?></td>
                    </tr>
                    <?php
                    }
                ?>
            </table>
            <?php
            }
            else{ echo 'Any Supplier not found';}
    }
    else{echo 'Please select a valid branch for show supplier suggest';}
?>
