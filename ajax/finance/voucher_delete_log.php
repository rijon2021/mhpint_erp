<?php
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    $bID    = intval($_GET['voucher_delete_log']);
    $search_date=$_GET['search_date'];
    if($search_date=='in'){
        $sd='veTime';
    }else{$sd='actionTime';}
    $pbStatus=$db->modulePermission(96,'bID');
    if(empty($start)){$start=TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $end=$en+1;
    $q=array();
    $q[]=$sd.' between '.$start.' and '.$end;
    $q[]='bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$q[]='bID='.$bID;}
    $sq=' where '.implode(' and ',$q);
    $query="
    select * from ".$general->table(150).$sq;
    $dVoucher=$db->fetchQuery($query);

    if(!empty($dVoucher)){
    ?>
    <div class="report_table">
        <table class="table table-striped table-bordered only_show">
            <tr>
                <th>SL</th>
                <th>Voucher ID</th>
                <th>Reference ID</th>
                <th>Voucher Category</th>
                <th>Date</th>
                <th>Remove Time</th>
                <th>Details</th>
            </tr>
            <?php
                $i=1;
                foreach($dVoucher as $v){
                    $vcTitle=$db->get_data($general->table(65),'vcID',$v['vcID'],'vcTitle');
                ?>
                <tr id="sale_return_tr<?=$v['dVeID']?>" class="sale_return_tr">
                    <td><?=$i++?></td>
                    <td><?=$v['veCode']?></td>
                    <td><?=$v['refID']?></td>
                    <td><?=$vcTitle?></td>
                    <td><?=$general->make_date($v['veTime'])?></td>
                    <td><?=$general->make_date($v['actionTime'])?></td>
                    <td><a href="javascript:void();" onclick="removeVoucherDetails('<?=$v['dVeID']?>');">Details</a></td>
                </tr>
                <tr id="s_r_d_tr_<?=$v['dVeID']?>" class="s_r_d_tr small_image" style="display: none;">
                    <td id="s_r_d_<?=$v['dVeID']?>" class="s_r_d" colspan="11" style="background-color: #D8EDF9;"></td>
                </tr>
                <?php
                }
            ?>
        </table>
    </div>
    <?php
    }
    else{echo m(222);}

?>