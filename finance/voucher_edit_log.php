<?php
    $pbStatus=$db->modulePermission(106,'bID');
    if(empty($pbStatus)){
        $error=__LINE__;SetMessage(52,$rModule['cmTitle']);
    }
    $veCode=$_GET['voucher'];
    $v=$erp->accVoucherInfoBycode($veCode);
    if(empty($v)){$error=__LINE__;SetMessage(63,'Voucher');}
    else{if(!in_array($v['bID'],$pbStatus)){$error=__LINE__;SetMessage(146,'This voucher edit log'); }}
    if(!isset($error)){
        $vcTitle=$db->get_data($general->table(65),'vcID',$v['vcID'],'vcTitle');
    ?>
    <div class="col-lg-12">
        <h3> Current (<?=$general->make_date($v['modifiedOn'],'time')?>)</h3>
        <table class="table table-striped table-bordered only_show">
            <tr>
                <th>Voucher ID</th>
                <th>Reference ID</th>
                <th>Voucher Category</th>
                <th>Date</th>
            </tr>
            <tr>
                <td><?=$veCode?></td>
                <td><?=$v['refID']?></td>
                <td><?=$vcTitle?></td>
                <td><?=$general->make_date($v['veTime'])?></td>
            </tr>
        </table>
    </div>
    <?php
        $ledgers=$db->selectAll($general->table(60),'where veID='.$v['veID']);
    ?>
    <div class="col-lg-12">
        <h3>Ledgers</h3>
        <table class="table table-striped table-bordered only_show">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Ledger</th>
                    <th>Particulars</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </tr>
            </thead>

            <?php
                $i=1;
                foreach($ledgers as $le){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$erp->accLedgerNameByID($le['lID'])?></td>
                    <td><?=$le['leParticulars']?></td>
                    <td><?=number_format($le['leAmountDr'],2)?></td>
                    <td><?=number_format($le['leAmountCr'],2)?></td>
                </tr>
                <?php
                }
            ?>
        </table>
    </div>
    <?php
        $dVoucher=$db->selectAll($general->table(150),'where veID='.$v['veID'].' order by modifiedOn desc');
        if(!empty($dVoucher)){
            ?>
            <h3>Previous record</h3>
            <?php
            foreach($dVoucher as $dv){
                $dLedger=$db->selectAll($general->table(151),'where dVeID='.$dv['dVeID']);
                $vcTitle=$db->get_data($general->table(65),'vcID',$dv['vcID'],'vcTitle');
            ?>
            <div class="col-lg-12">
                <h3><?=$general->make_date($dv['modifiedOn'],'time')?></h3>
                <table class="table table-striped table-bordered only_show">
                    <tr>
                        <th>Voucher ID</th>
                        <th>Reference ID</th>
                        <th>Voucher Category</th>
                        <th>Date</th>
                    </tr>
                    <tr>
                        <td><?=$veCode?></td>
                        <td><?=$dv['refID']?></td>
                        <td><?=$vcTitle?></td>
                        <td><?=$general->make_date($dv['veTime'])?></td>
                    </tr>
                </table>
            </div>
            <?php
                if(!empty($dLedger)){
            ?>
            <div class="col-lg-12">
                <h3>Ledgers</h3>
                <table class="table table-striped table-bordered only_show">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Ledger</th>
                            <th>Particulars</th>
                            <th>Debit</th>
                            <th>Credit</th>
                        </tr>
                    </thead>
                    <?php
                        $i=1;
                        foreach($dLedger as $ve){
                        ?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?=$erp->accLedgerNameByID($ve['lID'])?></td>
                            <td><?=$ve['leParticulars']?></td>
                            <td><?=number_format($ve['leAmountDr'],2)?></td>
                            <td><?=number_format($ve['leAmountCr'],2)?></td>
                        </tr>
                        <?php
                        }
                    ?>
                </table>
            </div>
            <?php  
                }
                else{
                    ?><h2>Any Ledger entry not change.</h2><?php
                }
            }
        }else{
        ?><h2>Any Edit history not found.</h2><?php
        }

    }
    else{show_msg();}
?>
