<?php
    $aStatus=$db->permission(14,'bID');
    $sup_name=$_GET['customer_entry_list'];
    $bID=intval($_GET['acc_branch']);
    $b=$erp->branchInfoByID($bID);
    if(!empty($b)){
        if(in_array($bID,$aStatus)){
            $allCus=array();
            $fCus = array();
            if($sup_name!=''){
                $suppliers = $db->selectAll($general->table(22),"where cCompanyName like '".$sup_name."%' and bID=".$bID." order by cCompanyName asc",'cID,cCompanyName,cAddress');
                if(!empty($suppliers)){
                    foreach($suppliers as $c){
                        $fCus[$c['cID']]=$c['cID'];
                        $allCus[$c['cID']]=$c;
                    }
                }
                if(!empty($fCus)){$query=' and cID not in('.implode(',',$fCus).')';}else{$query='';}
                $suppliers = $db->selectAll($general->table(22),"where cCompanyName like '%".$sup_name."%' and bID=".$bID." ".$query." order by cCompanyName asc",'cID,cCompanyName,cAddress');
                if(!empty($suppliers)){foreach($suppliers as $c){$allCus[$c['cID']]=$c;}}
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
                        <td><?=$general->search_result_show($sup_name,$c['cCompanyName'])?></td>
                        <td><?=$c['cAddress']?></td>
                    </tr>
                    <?php
                    }
                ?>
            </table>
            <?php
            }
            else{ echo 'Any customer not found';}
        } else{ echo 'You are not authorize to see this branch customer';}
    }
    else{echo 'Please select a valid branch for show customer suggest';}
?>
