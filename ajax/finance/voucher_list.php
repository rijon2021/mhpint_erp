<?php
    $q=array();
    $dStatus    = $db->permission(51,'bID');
    $shEdLog    = $db->modulePermission(106,'bID');
    $general->tableScrolScript();
?>
<div class="report_table">
    <?php
        if($_GET['v_code']!=''){
            $veCode=$_GET['v_code'];
            $ve=$erp->accVoucherInfoBycode($veCode);
            if(!empty($ve)){$q[]="veID='".$ve['veID']."'";}
            else{echo '<h2>Invalid Voucher ID</h2>';$error=__LINE__;}
        }
        else{
            $bID        = intval($_GET['acc_branch']);
            $start      = strtotime($_GET['st']);
            $en         = strtotime($_GET['et']);
            $search_type= $_GET['search_type'];
            $vcID       = intval($_GET['voucher_type']);
            $pmID       = intval($_GET['payment_mod']);
            if($bID!=0){
                $b=$erp->branchInfoByID($bID);if(empty($b)){echo 'Invalid branch.<br>';$error=__LINE__;}

                $q[]="bID=".$bID;
            }
            $q[]='veTime between '.$start.' and '.$en;
            if($search_type=='p'){
                $pm=$erp->accPMInfoByID($pmID);
                if(empty($pm)){echo 'Invalid payment mood';$error=__LINE__;}
                $q[]='pmID='.$pmID;
            }
            elseif($search_type=='v'){
                $vc=$erp->accVCInfoBycode($vcID);
                if(empty($vc)){echo 'Invalid Voucher type';$error=__LINE__;}
                $q[]='vcID='.$vcID;
            }
            $q[]="lID!=''";
        }

        if($_GET['voucher_list']!='draft'){
            $pbStatus=$db->modulePermission(74,'bID');
            if(!isset($error)){
                $q[]='bID in('.implode(',',$pbStatus).')';
                $query="where ".implode(' and ',$q);
                $query.=" order by veTime,createdOn asc";
                $ledgers=$db->selectAll($general->table(125),$query);
            ?>
            <table class="only_show table_fixed_header">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th class="nowrap">Date</th>
                        <th class="nowrap">Voucher ID</th>
                        <th class="nowrap">Ledger ID</th>
                        <th>Ledger</th>
                        <th>Mode</th>
                        <th style="width: 250px;">Particulars</th>
                        <th class="amount_td">Debit</th>
                        <th class="amount_td">Credit</th>
                        <th <?=(!isset($veCode))?'class="ed_n_del_col"':''?>>&nbsp;</th>
                        <th <?=(!isset($veCode))?'class="ed_n_del_col"':''?>>&nbsp;</th>
                        <th <?=(!isset($veCode))?'class="ed_n_del_col"':''?>>&nbsp;</th>
                        <th style="width: 60px;">Print </th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                        $total=1;
                        foreach($ledgers as $l){
                        ?>
                        <tr class="vc_<?=$l['veCode']?>">
                            <td><?=$total++?></td>
                            <td class="nowrap"><?=$general->make_date($l['veTime'])?></td>
                            <td class="nowrap"><a href="<?=MODULE_VOUCHER_LIST.'&v_code='.$l['veCode']?>"><?=$l['veCode']?></a></td>
                            <td class="nowrap"><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>"><?=$l['lCode']?></a></td>
                            <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>"><?=$l['lTitle']?></a></td>
                            <td><?=$l['pmTitle']?></td>
                            <td><?=$l['leParticulars']?></td>
                            <td class="amount_td"><?=number_format($l['leAmountDr'],2)?></td>
                            <td class="amount_td"><?=number_format($l['leAmountCr'],2)?></td>
                            <td <?=(!isset($veCode))?'class="ed_n_del_col"':''?>>
                                <?php
                                    if($l['vcOnlySystem']!=1){
                                    ?>
                                    <a href="<?=MODULE_VOUCHER_EDIT?>&edit=<?=$l['veCode']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <?php
                                    }else{echo '&nbsp;';}
                                ?>
                            </td>
                            <td <?=(!isset($veCode))?'class="ed_n_del_col"':''?>>
                                <?php
                                    if($l['vcOnlySystem']!=1){
                                        if(in_array($l['bID'],$dStatus)){
                                        ?><a href="javascript:void()" onclick="vchRemove('<?=$l['veCode']?>');"><img src="images/del.png"></a><?php
                                        }else{echo '&nbsp;';}
                                    }else{echo '&nbsp;';}
                                ?>
                            </td>
                            <td <?=(!isset($veCode))?'class="ed_log"':''?>>
                                <?php
                                    if(!empty($shEdLog)){
                                        if(in_array($l['bID'],$shEdLog)){
                                        ?><a target="_blank" href="?<?=MODULE_URL?>=voucher_edit_log&voucher=<?=$l['veCode']?>"><b>L</b></a><?php
                                        }else{echo '&nbsp;';}
                                    }else{echo '&nbsp;';}
                                ?>
                            </td>
                            <td>
                                <div style="width: 60px !important;">
                                    <a target="_blank" href="<?=URL?>?print=voucher&voucher=<?=$l['veCode']?>&leID=<?=$l['leID']?>"><img src="images/v_icon.png"></a>
                                    <a target="_blank" href="<?=URL?>?print=ledger_entry&ledger_entry=<?=$l['leID']?>"><img src="images/m_icon.png"></a>
                                </div>
                            </td>
                        </tr>
                        <?php
                        }
                    ?>
                </tbody>
            </table>
            <?php
            }
        }
        else{
            $pbStatus=$db->modulePermission(74,'bID');
            if(!isset($error)){
                $q[]='bID in('.implode(',',$pbStatus).')';
                $query="where ".implode(' and ',$q);
                $query.=" order by veTime,createdOn asc";
                $ledgers=$db->selectAll($general->table(126),$query);
            ?>
            <table class="table table-striped table-bordered table-hover only_show table_fixed_header">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Voucher ID</th>
                        <th>Ledger ID</th>
                        <th>Ledger</th>
                        <th>Mode</th>
                        <th>Particulars</th>
                        <th class="amount_td">Debit</th>
                        <th class="amount_td">Credit</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $total=1;
                        foreach($ledgers as $l){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$general->make_date($l['veTime'])?></td>
                            <td><?=$l['veCode']?></td>
                            <td><?=$l['lCode']?></td>
                            <td><?=$l['lTitle']?></td>
                            <td><?=$l['pmTitle']?></td>
                            <td><?=$l['leParticulars']?></td>
                            <td class="amount_td"><?=number_format($l['leAmountDr'],2)?></td>
                            <td class="amount_td"><?=number_format($l['leAmountCr'],2)?></td>
                            <td><a href="?<?=MODULE_URL?>=journal_voucher_entry&draft_no=<?=$l['veID']?>" class="btn btn-info">Edit</a></td>
                        </tr>
                        <?php
                        }
                    ?>
                </tbody>
            </table>
            <?php
            }
        }
    ?>
</div>