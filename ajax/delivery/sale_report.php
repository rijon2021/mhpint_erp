<?php
    $pbStatus=$db->modulePermission(13,'bID');
    if(!empty($pbStatus)){
        $start  = strtotime($_GET['st']);
        $end    = strtotime($_GET['et']);
        $bID    = intval($_GET['branch']);
        if(empty($start)){$start = TODAY_TIME;}
        if(empty($end)){$end=TOMORROW_TIME;}
        $q=array();
        $q[]='bID in('.implode(',',$pbStatus).')';
        $q[]='sDeleviry in(0,'.DELIVERY_STATUS_FULL_DRAFT.','.DELIVERY_STATUS_PARTIAL_DRAFT.')';
        $q[]='billingDate between '.$start.' and '.$end;
        if($bID!=0){$q[]='bID='.$bID;}
        $swllData = $db->selectAll($general->table(30),'where '.implode(' and ',$q));
        if(!empty($swllData)){
        ?>
        <table class="table table-striped table-bordered table-hover only_show  purchase_draft_list_table">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Invoice ID</th>
                    <th>Invoice Dt</th>
                    <th>Sales By</th>
                    <th>Customer</th>
                    <th>Select</th>
                    <th style="text-align:center;">Full</th>
                    <th style="text-align:center;">Partial</th>
                </tr>
            </thead>
            <tbody id="">
                <?php
                    $i=1;
                    foreach($swllData as $s){
                        $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
                        $general->arrayContentShow($c);
                    ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=$s['invoiceNumber']?></td>
                        <td><?=date('d/m/Y',$s['billingDate'])?></td>
                        <td><?=$erp->userNameByID($s['createdBy'])?></td>
                        <td><?=$c['cCompanyName']?></td>
                        <td><a href="javascript:void();" onclick="delivery_invoice_select('<?=$s['sID']?>')">Select</a></td>
                        <td id="dl_f_<?=$s['sID']?>">
                            <?php
                                if($s['sDeleviry']==0||$s['sDeleviry']==DELIVERY_STATUS_FULL_DRAFT){
                                ?>
                                <a href="javascript:void();" onclick="delivery_full('<?=$s['sID']?>')" class="btn btn-info">Full</a>
                                <?php
                                }
                                else{echo '&nbsp;';}
                            ?>
                        </td>
                        <td id="dl_p_<?=$s['sID']?>">
                            <?php
                                if($s['sDeleviry']==0||$s['sDeleviry']==DELIVERY_STATUS_PARTIAL_DRAFT){
                                ?>
                                <a href="javascript:void();" onclick="delivery_partial('<?=$s['sID']?>')" class="btn btn-info">Partial</a>
                                <?php
                                }
                                else{echo '&nbsp;';}
                            ?>
                        </td>
                    </tr>
                    <?php
                    }
                ?>
            </tbody>
        </table>
        <?php
        }else{echo m(222);}
    }else{echo 'You are not authorize to any delivery entry';}
?>
