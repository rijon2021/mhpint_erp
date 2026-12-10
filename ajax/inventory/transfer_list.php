<?php
    $fStatus= $db->permission(53,'bID');
    $tStatus= $db->permission(54,'bID');
    $eStatus=$db->permission(52,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(!empty($fStatus)&&!empty($tStatus)){
        if(empty($start)){$start = TODAY_TIME;}
        //    if(empty($en)){$en = TODAY_TIME;}
        if(empty($en)){$en=TOMORROW_TIME;}
        $en++;
        $fbID            = intval($_GET['fr_branch']);
        $tbID            = intval($_GET['to_branch']);

        $q = ' where ptrDate between '.$start.' and '.$en.' and ptrFbID in('.implode(',',$fStatus).')  and ptrTbID in('.implode(',',$tStatus).')';
        if($fbID!=0){$q.= ' and ptrFbID='.$fbID;}
        if($tbID!=0){$q.= ' and ptrTbID='.$tbID;}
        $allTransfers = $db->selectAll($general->table(42),$q,'ptrID,ptrDate,ptrFbID,ptrTbID,voucherID,createdBy');
        if(!empty($allTransfers)){                                                                                         

            $general->arrayIndexChange($allTransfers,'ptrID');
            $br=array();foreach($allTransfers as $ap){$br[$ap['ptrFbID']]=$ap['ptrFbID'];$br[$ap['ptrTbID']]=$ap['ptrTbID'];}
            $b=$db->selectAll($general->table(39),'where bID in('.implode(',',$br).')','bID,bName');
            $general->arrayIndexChange($b,'bID');
            $general->tableScrolScript();
        ?>                                 
        <div class="report_table">
            <table class="table table-striped table-bordered table-hover only_show table_fixed_header"> 
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Voucher ID</th>
                        <th>Post By</th>
                        <th><img src="images/view_detailed.png" alt=""></th>
                        <th>D</th>
                        <th>E</th>
                    </tr>
                </thead> 
                <tbody>   
                    <?php
                        $i=1;;
                        foreach($allTransfers as $at){
                        ?> 
                        <tr class="transection_tr all_transection_list" id="transection_tr<?=$at['ptrID']?>">
                            <td><?=$i++?></td>
                            <td><?=$general->make_date(@$at['ptrDate'],'time')?></td>
                            <td><?=$b[$at['ptrFbID']]['bName']?></td>
                            <td><?=$b[$at['ptrTbID']]['bName']?></td>
                            <td><?=$at['voucherID']?></td>
                            <td><?=$erp->userNameByID($at['createdBy'])?></td>
                            <td><a href="<?=URL?>/?print=transfer_details&transfer_details=<?=$at['voucherID']?>" target="_blank"><img src="images/view_detailed.png" alt=""></a></td>
                            <td><a href="javascript:void();" onclick="transfer_details('<?=$at['ptrID']?>')"><img src="images/sic.png"></a></td>
                            <td><?php
                                if(in_array($at['ptrFbID'],$eStatus)){
                                ?><a href="?module=product_transfer&edit=<?=$at['voucherID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a><?php
                                }else{echo '&nbsp;';}
                            ?></td>
                        </tr>
                        <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
        }
        else{echo m(222);}
    }else{echo m(222);}
?>