<?php
    $sbStatus = $db->permission(42,'bID');
    if(empty($sbStatus)){$general->redirect(URL,array(59,$rModule['cmTitle']));}
    if(isset($_GET['edit'])){
        $bID    = intval($_GET['b']);
        $pmID   = intval($_GET['pm']);
        $b=$erp->branchInfoByID($bID);
        if(empty($b)){$general->redirect($pUrl,63,'Branch');}
        elseif(!in_array($b['bID'],$sbStatus)){$general->redirect($pUrl,array(59,'This relation'));}
        $pm=$erp->accPMInfoByID($pmID);
        if(empty($pm)){$general->redirect($pUrl,63,'Payment method');}
        $pmr=$db->getRowData($general->table(68),'where pmID='.$pmID.' and bID='.$bID);
        $l=$erp->accLedgerInfoByID($pmr['lID']);
        if(isset($_POST['edit'])){
            $ledger     = $_POST['acc_ledger'];
            $ledgerInfo=$erp->accLedgerInfoByID($ledger);
            if(empty($ledgerInfo)){SetMessage(63,'Ledger');$error=__LINE__;}
            elseif($ledgerInfo['bID']!=$bID){SetMessage(63,'Ledger');$error=__LINE__;}
            if(!isset($error)){
                if(empty($pmr)){
                    $data=array(
                        'bID'   => $bID,
                        'pmID'  => $pmID,
                        'lID'   => $ledger
                    );
                    $insert=$db->insert($general->table(68),$data);
                    if($insert){$general->redirect($pUrl,29,'Relation');}else{SetMessage(66);}
                }
                else{
                    $data=array(
                        'lID'   => $ledger
                    );
                    $where=array(
                        'bID'   => $bID,
                        'pmID'  => $pmID
                    );
                    $update=$db->update($general->table(68),$data,$where);
                    if($update){$general->redirect($pUrl,30,'Relation');}else{SetMessage(66);}
                }
                $data = array(
                    'lCode'     => $lCode,
                    'caID'      => $caID,
                    'bID'       => $bID,
                    'lTitle'    => $ledger,
                    'lLocation' => $location,
                    'modifiedOn'=> UID,
                    'modifiedBy'=> TIME
                );
                $where=array('lID'=>$lID);
                $update=$db->update($general->table(64),$data,$where);
                if($update){$general->redirect($pUrl,29,'Ladger');}else{SetMessage(66);}
                //echo mysqli_error($GLOBALS['connection']);
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],1=>'Edit');$general->breadcrumb($data);

        show_msg();
    ?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <form class="form-horizontal" role="form" method="POST">
            <table class="table table-bordered s_table">
                <tr>
                    <td class="al_right">Branch</td>
                    <td>
                        <input type="hidden" disabled="disabled" id="acc_branch" value="<?=$b['bID']?>">
                        <?=$b['bName']?>
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Chart Accounts</td>
                    <td>
                        <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$l['caID'],'purchase_select_box','','onchange="acc_chart_accounts_change()"','n');?>
                        <script type="text/javascript">$(document).ready(function(){acc_chart_accounts_change('<?=$l['lID']?>');});</script>
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Ledger name:</td>
                    <td><select id="acc_ladger" name="acc_ledger" class="purchase_select_box"></select></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input  type="submit" name="edit" class="btn btn-info" value="Save"></td>
                </tr>
            </table>
        </form>
    </div>
    <?php
    }
    else{
    ?>
    <?php show_msg();?>
    <div class="col-lg-12 special_input">
        <table class="table table-striped table-bordered only_show">
            <thead>
                <tr>
                    <th style="width: 3%;">SN</th>
                    <th>Branch</th>
                    <th>Payment mood</th>
                    <th>Ledger</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <?php
                $pmbs=$db->selectAll($general->table(39).' b inner join '.$general->table(67).' pm left join '.$general->table(68).' pmr on(pm.pmID=pmr.pmID and b.bID=pmr.bID) left join '.$general->table(64).' l on(pmr.lID=l.lID)','where b.bID in('.implode(',',$sbStatus).')  order by b.bOrder asc','pm.pmID,pm.pmTitle,b.bID,b.bName,pmr.lID,l.lTitle');
                $i=1;
                foreach($pmbs as $p){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$p['bName']?></td>
                    <td><?=$p['pmTitle']?></td>
                    <td><?=$p['lTitle']?></td>

                    <td><a href="<?=$pUrl?>&edit=1&b=<?=$p['bID']?>&pm=<?=$p['pmID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                    </td>
                </tr>
                <?php
                }    
            ?>
        </table>
    </div>
    <?php
    }

?>