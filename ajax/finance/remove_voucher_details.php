<?php
    $pbStatus=$db->modulePermission(107,'bID');
    $dVeID=intval($_GET['remove_voucher_details']);
    $v=$db->get_rowData($general->table(150),'dVeID',$dVeID);
    if(empty($v)){echo '<h3>Invalid details request.</h3>';$error=__LINE__;}
    elseif(!in_array($v['bID'],$pbStatus)){echo 'You are not authorize to see this.';$error=__LINE__;}
    if(!isset($error)){
        $ledgers=$db->selectAll($general->table(151),'where dVeID='.$v['dVeID']);
    ?>
    <div class="col-lg-12">
        <h3>Ledgers</h3>
        <table class="table table-striped table-bordered only_show">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Ledger</th>
                    <th>Ledger ID</th>
                    <th>Particulars</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </tr>
            </thead>
            <?php
                $i=1;
                foreach($ledgers as $le){
                    $l=$erp->accLedgerInfoByID($le['lID']);
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$l['lTitle']?></td>
                    <td><?=$l['lCode']?></td>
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
        $oVoucher=$db->selectAll($general->table(150),'where veID='.$v['veID'].' and dVeID!='.$v['dVeID']);
        if(!empty($oVoucher)){
            echo '<br><br><h3>Edit History</h3><hr>';
            foreach($oVoucher as $dv){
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
                        <td><?=$v['veCode']?></td>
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
                                <th>Ledger Id</th>
                                <th>Particulars</th>
                                <th>Debit</th>
                                <th>Credit</th>
                            </tr>
                        </thead>
                        <?php
                            $i=1;
                            foreach($dLedger as $ve){
                                $l=$erp->accLedgerInfoByID($ve['lID']);
                            ?>
                            <tr>
                                <td><?=$i++?></td>
                                <td><?=$l['lTitle']?></td>
                                <td><?=$l['lCode']?></td>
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
        }
    }

?>
