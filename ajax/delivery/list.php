<?php
    $eStatus    = $db->permission(65);
    $vStatus    = $db->modulePermission(32,'bID');
    $start      = strtotime($_GET['st']);
    $en         = strtotime($_GET['et']);
    $bID        = intval($_GET['sale_branch']);
    $createdBy  = intval($_GET['sales_by']);
    $cID        = intval($_GET['cus_i_code']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    if(!empty($vStatus)){
        $en=strtotime('+ 1 day',$en);
        $query='where  dEntryTime between '.$start.' and '.$en.' and bID in('.implode(',',$vStatus).')';
        if($bID!=0){$query.=' and bID='.$bID;}
        if($cID!=0){$query.=' and cID='.$cID;}
        if($createdBy!=0){$query.=' and sBy='.$createdBy;}
        $query.=' order by dEntryTime desc';
        //echo $general->make_date(1416978626);echo'<br>'; 
        $rowPP = 20;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        $pageination= $general->pagination_init($general->table(99),$rowPP,$cp,$query);
        $dList      = $db->selectAll($general->table(99),$query.$pageination['limit']);
        $total      = $pageination['start'];
        if(!empty($dList)){
            $general->tableScrolScript();
        ?>
        <table class="table only_show table_fixed_header">
            <tr>
                <th>#</th>
                <th>Delivery Dt</th>
                <th>Delivery ID</th>
                <th>Invoice Dt</th>
                <th>Invoice ID</th>
                <th>Customer</th>
                <th>Sales By</th>
                <th>Delivery Person</th>
                <th>POST By</th>
                <th>Type</th>
                <th><img src="images/view_detailed.png" alt=""></th>
                <?php if($eStatus==true){ ?><th>E</th><?php } ?>
                <th>Details</th>
            </tr>
            <?php
                foreach($dList as $d){
                ?>
                <tr id="delivery_list_<?=$d['dID']?>" class="delivery_list">
                    <td><?=$total++?></td>
                    <td><?=$general->make_date($d['dEntryTime'])?></td>
                    <td><?=$d['dInvoiceId']?></td>
                    <td><?=$general->make_date($d['billingDate'])?></td>
                    <td><?=$d['InvoiceNumber']?></td>
                    <td><?=$d['cCompanyName']?></td>
                    <td><?=$d['uFullName']?></td>
                    <td><?=$d['dDeliveryMan']?></td>
                    <td><?=$d['postBy']?></td>
                    <td><?=($d['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$d['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE)?'P':'F'?></td>
                    <td><a href="<?=URL?>/?print=delivery_details&delivery_details=<?=$d['dInvoiceId']?>" target="_blank"><img src="images/view_detailed.png" alt=""></a></td>
                    <?php if($eStatus==true){ ?>
                        <td>
                            <a href="?<?=MODULE_URL?>=delivery_note&edit=<?=$d['dID']?>"> _E_ </a>
                        </td>
                        <?php } ?>
                    <td><a href="javascript:void();" onclick="delivery_details('<?=$d['dID']?>')"><img src="images/sic.png" alt=""></a></td>
                </tr>
                <?php
                }
            ?>
        </table>
        <div class="pagined_footer">
            <ul class="pagination">
                <?php $general->paginationAjax($pageination['currentPage'],$pageination['TotalPage'],'delivery_list(SET_PAGE_NAME)'); ?>
            </ul>
        </div>
        <?php
        }
        else{echo m(222);}
    }else{echo m(222);}
?>