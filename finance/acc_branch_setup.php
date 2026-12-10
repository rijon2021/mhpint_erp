<?php
    $tPTbl = 39;
    $sbStatus=$db->modulePermission(73,'bID');
    $sbeStatus = $db->permission(39,'bID');
    if(isset($_GET['edit'])){
        if(empty($sbeStatus)){$general->redirect(URL,array(59,$rModule['cmTitle']));}
        $bID=intval($_GET['edit']);
        $b = $db->get_rowData($general->table($tPTbl),'bID',$bID);
        if(empty($b)){$general->redirect($pUrl,37,'Branch');}
        if(!in_array($b['bID'],$sbeStatus)){$general->redirect($pUrl,array(59,$rModule['cmTitle']));}
        $edType=$_GET['type'];
        if($edType=='s'){
            $colTitle = 'Sale Ledger';
            $columnName='bSaleLedger';
        }
        elseif($edType=='p'){
            $colTitle = 'Purchase Ledger';
            $columnName='bPurLedger';
        }
        elseif($edType=='o'){
            $colTitle = 'Opening Ledger';
            $columnName='bOpBalLedger';
        }
        elseif($edType=='cs'){
            $colTitle = 'Cash Ledger';
            $columnName='bCashLedger';
        }
        elseif($edType=='t'){
            $colTitle = 'Transfer Ledger';
            $columnName='bTransferLedger';
        }
        elseif($edType=='ccs'){
            $colTitle = 'Cash Customer';
            $columnName='bCashCustomer';
        }
        else{

        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$b['bName'],'1'=>'Edit');$general->breadcrumb($data);
        if(isset($_POST['edit'])){
            if($edType=='ccs'){
                $cID=intval($_POST['customer']);
                $c=$erp->customerInfoByID($cID);
                if(empty($c)){$error=$error=__LINE__;SetMessage(63,'Customer');}
                elseif($c['bID']!=$bID){$error=$error=__LINE__;SetMessage(63,'Customer');}
                else{
                   $data = array($columnName=>$cID);
                    $where=array('bID'=>$bID);
                    $update = $db->update($general->table($tPTbl),$data,$where);
                    if($update){$general->redirect($pUrl,30,'Branch '.$colTitle);} 
                }
            }
            else{
                $lID= intval($_POST['acc_ladger']);
                $l=$erp->accLedgerInfoByID($lID);
                if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
                elseif($l['bID']!=$bID){SetMessage(63,'Ledger');$error=__LINE__;}
                if(!isset($error)){
                    $data = array($columnName=>$lID);
                    $where=array('bID'=>$bID);
                    $update = $db->update($general->table($tPTbl),$data,$where);
                    if($update){$general->redirect($pUrl,30,'Branch '.$colTitle);}
                }
            }
        }
        show_msg();
    ?>
    <div class="col-lg-12">
        <h2 class="sub-header">Branch <?=$colTitle?> Edit</h2>
        <input type="hidden" value="<?=$bID?>" id="acc_branch">
        <form method="post" action="" method="POST">
            <table>
                <tr>
                    <td>Branch</td>
                    <td><?=$b['bName']?></td>
                </tr>
                <?php
                    if($edType=='ccs'){
                        $customers=$db->selectAll($general->table(22),'where bID='.$bID.' and IsActive=1');
                        if(!empty($customers)){
                        ?>
                        <tr>
                            <td>Customer</td>
                            <td>
                                <select class="search_select_drop" name="customer">
                                    <option value="">Select Cash Customer</option>
                                    <?php
                                        foreach($customers as $c){
                                        ?>
                                        <option value="<?=$c['cID']?>"><?=$c['cCompanyName']?>(<?=$c['lCode']?>)</option>
                                        <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <?php
                        }
                    }
                    else{
                    ?>
                    <tr>
                        <td>Chart Accounts</td>
                        <td>
                            <?php
                                $cl=$erp->accLedgerInfoByID($b[$columnName]);
                                $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$cl['caID'],'purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?>
                            <script type="text/javascript">
                                $(document).ready(function(){
                                    acc_chart_accounts_change(<?=$b[$columnName]?>);
                                });
                            </script>
                        </td>
                    </tr>
                    <tr>
                        <td>Ledger</td>
                        <td><select id="acc_ladger" name="acc_ladger" class="purchase_select_box search_select_drop"></select></td>
                    </tr>
                    <?php
                    }
                ?>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="edit" value="Save" class="btn btn-success"></td>
                </tr>
            </table>
        </form>
    </div>
    <?php
    }
    else{
        if($db->checkRole(8)==true){ $addBtn = '<a href="'.$pUrl.'&add" class="btn btn-default">Add New</a>';}else{$addBtn='';}
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
    ?>
    <?php show_msg();?>
    <div class="table-responsive">
        <?php
            $branches      = $db->selectAll($general->table($tPTbl),'where bID in ('.implode(',',$sbStatus).') order by bOrder asc');
            $general->arrayContentShow($branches);
            $total          = 1;
        ?>
        <div class="col-lg-12">
            <table class="table table-hover only_show">
                <thead>
                    <tr>
                        <th>SN</th>
                        <th>Branch name</th>
                        <th>Purchase Ledger</th>
                        <th>Sale Ledger</th>
                        <th>Opening</th>
                        <th>Cash Ledger</th>
                        <th>Transfer Ledger</th>
                        <th>Cash Customer</th>
                    </tr>
                </thead>
                <?php
                    $lgs =array();foreach($branches as $b){
                        $lgs[$b['bSaleLedger']]     =$b['bSaleLedger'];
                        $lgs[$b['bPurLedger']]      =$b['bPurLedger'];
                        $lgs[$b['bOpBalLedger']]    =$b['bOpBalLedger'];
                        $lgs[$b['bCashLedger']]     =$b['bCashLedger'];
                        $lgs[$b['bTransferLedger']] =$b['bTransferLedger'];
                    }
                    if(!empty($lgs)){
                        $ledgers=$db->selectAll($general->table(64),'where lID in('.implode(',',$lgs).')');
                        $general->arrayIndexChange($ledgers,'lID');
                    }

                    foreach($branches as $b){
                        if(in_array($b['bID'],$sbeStatus)){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$b['bName']?></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=p"><?=(isset($ledgers[$b['bPurLedger']]))?$ledgers[$b['bPurLedger']]['lTitle']:'Not Set'?></a></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=s"><?=(isset($ledgers[$b['bSaleLedger']]))?$ledgers[$b['bSaleLedger']]['lTitle']:'Not Set'?></a></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=o"><?=(isset($ledgers[$b['bOpBalLedger']]))?$ledgers[$b['bOpBalLedger']]['lTitle']:'Not Set'?></a></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=cs"><?=(isset($ledgers[$b['bCashLedger']]))?$ledgers[$b['bCashLedger']]['lTitle']:'Not Set'?></a></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=t"><?=(isset($ledgers[$b['bTransferLedger']]))?$ledgers[$b['bTransferLedger']]['lTitle']:'Not Set'?></a></td>
                            <td>
                                <?php
                                    $bTc='Not Set';
                                    if($b['bCashCustomer']!=''){
                                        $c=$erp->customerInfoByID($b['bCashCustomer']);
                                        if(!empty($c)){
                                            if($c['bID']==$b['bID']){
                                                $bTc=$c['cCompanyName'];
                                            }
                                        }
                                    }
                                ?>
                                <a href="<?=$pUrl?>&edit=<?=$b['bID']?>&type=ccs"><?=$bTc?></a>
                            </td>
                        </tr>
                        <?php
                        }
                        else{
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$b['bName']?></td>
                            <td><?=(isset($ledgers[$b['bPurLedger']]))?$ledgers[$b['bPurLedger']]['lTitle']:'Not Set'?></td>
                            <td><?=(isset($ledgers[$b['bSaleLedger']]))?$ledgers[$b['bSaleLedger']]['lTitle']:'Not Set'?></td>
                            <td><?=(isset($ledgers[$b['bOpBalLedger']]))?$ledgers[$b['bOpBalLedger']]['lTitle']:'Not Set'?></td>
                            <td><?=(isset($ledgers[$b['bCashLedger']]))?$ledgers[$b['bCashLedger']]['lTitle']:'Not Set'?></td>
                            <td><?=(isset($ledgers[$b['bTransferLedger']]))?$ledgers[$b['bTransferLedger']]['lTitle']:'Not Set'?></td>
                        </tr>
                        <?php
                        }
                    }

                ?>
            </table>
        </div>
    </div>
    <?php
    }
?>