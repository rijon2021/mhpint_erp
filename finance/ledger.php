<?php
    $sbaStatus = $db->permission(37,'bID');
    $sbeStatus = $db->permission(38,'bID');
    $pbStatus  = $db->modulePermission(38,'bID');
    if(isset($_GET['add'])){
        $data = array($pUrl=>$rModule['cmTitle'],1=>'Ledger add');
        $general->breadcrumb($data);
        if(isset($_POST['add'])){
            $bID        = intval($_POST['branch']);
            $caID       = intval($_POST['chart_acc']);
            $title      = $_POST['ledger'];
            $location   = $_POST['location'];
            $op_bal     = floatval($_POST['op_bal']);
            $column_type= intval($_POST['column_type']);
            if(empty($title)){SetMessage(36,'Ledger name');$error=__LINE__;}

            $b=$erp->branchInfoByID($bID);
            if(empty($b)){SetMessage(63,'Branch');$error=__LINE__;}
            elseif(!isset($_POST['support_acc'])){
                if($b['bOpBalLedger']==0){SetMessage(129);$error=__LINE__;}
                else{
                    $obl=$erp->accLedgerInfoByID($b['bOpBalLedger']);
                    if(empty($obl)){SetMessage(129);$error=__LINE__;}
                    if($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
                }
            }
            else{if($op_bal>0){$error=__LINE__;SetMessage(63,'opening balance for support ledger.');}}
            if($erp->accColumnValidityCheck($column_type)==false){SetMessage(63,'Column Type');$error=__LINE__;}
            $ca=$db->get_rowData($general->table(62),'caID',$caID);
            if(empty($ca)){SetMessage(63,'Chart Accounts');$error=__LINE__;}

            if(!isset($error)){
                $trStart=$db->transactionStart();
                $lCode=$erp->accNewLedger($caID,$bID,$b['bInvPrf'],$title,$location);
                if($lCode!==false){
                    $l=$erp->accLedgerInfoBycode($lCode);
                    $lID=$l['lID'];
                    if(!isset($_POST['support_acc'])){
                        $lg=array($lID,$b['bOpBalLedger']);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate($column_type,$op_bal);
                        $support='Op';
                    }
                    else{
                        $lg=array($lID);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate($column_type,$op_bal);
                        $support='Yes';
                    }
                    $newVoucher=$erp->accNewVoucherCreate($bID,ACCOUNT_OPENING_BALANCE_VCID,'Opening',TODAY_TIME,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],$support,'No',VE_TYPE_OPENING_BALANCE,$lID);
                    if($newVoucher==false){$error=__LINE__;SetMessage(66);}
                }else{$error=__LINE__;SetMessage(66);}
            }
            if(isset($trStart)){
                if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
                mysqli_query($GLOBALS['connection'],$ac);
                if($ac=='COMMIT'){
                    $general->redirect($pUrl,29,'Ledger');
                }
            }
        }
        if(isset($error)){if(SHOW_ERROR_LINE=='Yes'){SetMessage(63,'Error No : '.$error);}}
    ?>
    <?php show_msg();?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <div class="col-lg-6">
            <form class="form-horizontal" role="form" method="POST">
                <script type="text/javascript">
                    function charts_accounts_column_type(currentValue){
                        var chType=new Array;
                        <?php $acTypes=$db->selectAll($general->table(62),'where IsActive=1'); foreach($acTypes as $a){echo 'chType['.$a['caID'].']='.$a['maColumnType'].';';} ?>
                        if(chType.indexOf(currentValue)!=-1){$('#column_type').val(chType[currentValue]);}
                    }
                </script>
                <table class="table table-bordered s_table">
                    <tr>
                        <td class="al_right">Branch</td>
                        <td><?php $erp->dropdownBranch('branch',$sbaStatus,(!isset($_POST['branch']))?USER_BID:$_POST['branch'],'new_product_select search_select_drop','y');?></td>
                    </tr>
                    <tr>
                        <td class="al_right">Chart Accounts</td>
                        <td><?php $db->dropdownInput(62,'chart_acc','caID','caTitle',@$_POST['chart_acc'],'new_product_select search_select_drop ','y','onchange="charts_accounts_column_type(this.value)"');?></td>
                    </tr>
                    <tr>
                        <td class="al_right">Ledger name:</td>
                        <td><input type="text" name="ledger" value="<?=@$_POST['ledger']?>"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Location :</td>
                        <td><input type="text" name="location" value="<?=@$_POST['location']?>"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Opening Balance :</td>
                        <td>
                            <input type="text" name="op_bal" value="<?=(isset($_POST['op_bal']))?$_POST['op_bal']:"0.00"?>">
                            <?php $erp->accColumnNameSelectOption(@$_POST['column_type'],'column_type');?>
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">Support Account</td>
                        <td><input type="checkbox" value="1" name="support_acc"></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input  type="submit" name="add" class="btn btn-info" value="Save"></td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
        $opEditStatus=$db->permission(59,'bID');
        $lID = intval($_GET['edit']);
        $l = $db->get_rowData($general->table(64),'lID',$lID);
        if(empty($l)){$general->redirect($pUrl,37,'Ladger');}
        elseif(!in_array($l['bID'],$sbeStatus)){$general->redirect($pUrl,59,'This ledger');}
        if(!isset($_GET['op_edit'])){
            $general->arrayContentShow($l);
            if(isset($_POST['edit'])){
                $caID       = intval($_POST['chart_acc']);
                $ledger     = $_POST['ledger'];
                $location   = $_POST['location'];

                if(empty($ledger)){SetMessage(36,'Ledger name');$error=__LINE__;}
                $ca=$db->get_rowData($general->table(62),'caID',$caID);
                if(empty($ca)){SetMessage(63,'Chart Accounts');$error=__LINE__;}

                if(!isset($error)){
                    $data = array(
                        'caID'          => $caID,
                        'lTitle'        => $ledger,
                        'lLocation'     => $location,
                        'modifiedBy'    => UID,
                        'modifiedOn'    => TIME
                    );
                    $where=array('lID'=>$lID);
                    $update=$db->update($general->table(64),$data,$where);
                    if($update){$general->redirect($pUrl,29,'Ladger');}else{SetMessage(66);}
                    //                                    echo mysqli_error($GLOBALS['connection']);
                }
            }
            if(in_array($l['bID'],$opEditStatus)){
                $addBtn = '<a href="'.$pUrl.'&edit='.$lID.'&op_edit=1"><button type="button" class="btn btn-default">Edit Opening Balance</button></a>';
            }else{$addBtn='';}

            $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$l['lTitle'],1=>'Edit');$general->breadcrumb($data,$addBtn);
        ?> 
        <div class="col-sm-12" style="margin-bottom: 10px;">
            <div id="message_show_box"><?=show_msg()?></div>
            <form class="form-horizontal" role="form" method="POST">
                <script type="text/javascript">
                    function charts_accounts_column_type(currentValue){
                        var chType=new Array;
                        <?php
                            $acTypes=$db->selectAll($general->table(62),'where IsActive=1');
                            foreach($acTypes as $a){echo 'chType['.$a['caID'].']='.$a['maColumnType'].';';}
                        ?>
                        $('#column_type').val(chType[currentValue]);
                    }
                </script>
                <table class="table table-bordered s_table">
                    <tr>
                        <td class="al_right">Branch</td>
                        <td><input type="text" value="<?=$erp->branchNameByID($l['bID'])?>" disabled></td>
                    </tr>
                    <tr>
                        <td class="al_right">Chart Accounts</td>
                        <td><?php $db->dropdownInput(62,'chart_acc','caID','caTitle',$l['caID'],'search_select_drop width147','y','onchange="charts_accounts_column_type(this.value)"');?></td>
                    </tr>
                    <tr>
                        <td class="al_right">Ledger name:</td>
                        <td><input type="text" name="ledger" value="<?=$l['lTitle']?>"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Location :</td>
                        <td><input type="text" name="location" value="<?=$l['lLocation']?>"></td>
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
            if(!in_array($l['bID'],$opEditStatus)){$general->redirect($pUrl.'&edit='.$lID,59,'This Ledger Opening Balance');}
            $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$l['lTitle'],$pUrl.'&edit='.$lID=>'Edit',1=>'Opening Balance Edit');$general->breadcrumb($data);
            $voucher = $db->getRowData($general->table(59),'where veType='.VE_TYPE_OPENING_BALANCE.' and veRef='.$l['lID']);
            if(!empty($voucher)){
                $opLedger=$db->getRowData($general->table(60),'where lID='.$lID.' and veID='.$voucher['veID']);
                if(!empty($opLedger)){
                    $csLedger=$db->getRowData($general->table(60),'where lID!='.$lID.' and veID='.$voucher['veID']);
                    if(empty($csLedger)){$error=__LINE__;}
                }else{$error=__LINE__;}
            }else{$error=__LINE__;}
            if(isset($error)){$general->redirect($pUrl.'&edit='.$lID,151);}
            if($opLedger['leAmountDr']>0){
                $opBal=$opLedger['leAmountDr'];
                $opBalType=ACCOUNT_COLUMN_TYPE_DEBIT;

            }else{
                $opBal=$opLedger['leAmountCr'];
                $opBalType=ACCOUNT_COLUMN_TYPE_CREDIT;
            }
        ?>
        <div class="col-sm-12">
            <div id="message_show_box"><?=show_msg()?></div>
            <table class="table table-bordered s_table">
                <tr>
                    <td class="al_right">Branch</td>
                    <td><input type="text" value="<?=$erp->branchNameByID($l['bID'])?>" disabled></td>
                </tr>
                <tr>
                    <td class="al_right">Chart Accounts</td>
                    <td><?php $db->dropdownInput(62,'chart_acc','caID','caTitle',$l['caID'],'width149 search_select_drop','y','disabled');?></td>
                </tr>
                <tr>
                    <td class="al_right">Ledger name:</td>
                    <td><input type="text" name="ledger" value="<?=$l['lTitle']?>" disabled></td>
                </tr>
                <tr>
                    <td class="al_right">Location :</td>
                    <td><input type="text" name="location" value="<?=$l['lLocation']?>" disabled></td>
                </tr>
                <tr>
                    <td class="al_right">Opening Date :</td>
                    <td> <input type="text" id="acc_date" value="<?=$general->make_date($voucher['veTime'],'d')?>" class="datepicker"></td>
                </tr>
                <tr>
                    <td class="al_right">Opening Balance :</td>
                    <td>
                        <input type="text" id="op_balance" style="float:left;margin-top:0px;" value="<?=(float)$opBal?>">
                        <?php $erp->accColumnNameSelectOption($opBalType,'column_type');?>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <input type="hidden" value="<?=$voucher['refID']?>" id="acc_ref">
                        <input  type="submit" id="jve_submit_btn" onclick="openingBalanceEdit('<?=$voucher['veCode']?>','<?=$lID?>','<?=$csLedger['lID']?>')" class="btn btn-info" value="Post">
                    </td>
                </tr>
            </table>
        </div>
        <?php
        }
    }
    else{
        $shInLg=$db->permission(66,'bID');
        $addBtn='';
        if(isset($_GET['inactives_leg'])){
            $tt='Active Ledger';
            $ttu='Inactive Ledger';
            $tu='';
            $tg='&inactives_leg=1';
        }
        else{
            $tt='Inactive Ledger';
            $ttu='Active Ledger';
            $tu='&inactives_leg=1';
            $tg='';
        }
        if(!empty($sbaStatus)){
            $addBtn.='<a href="'.$pUrl.'&add" class="btn btn-default">Add Ledger</a>';
        }
        if(!empty($shInLg)){$addBtn.='&nbsp;&nbsp;<a href="'.$pUrl.$tu.'" class="btn btn-default">'.$tt.'</a>';}
        $nLink = array();
        //        $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add Ledger</button></a>';
        $data = array($pUrl=>$ttu);$general->breadcrumb($data,$addBtn);

        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
            elseif($sby=='sb_ca'){$searchOrder = ' order by caTitle '.$orderBy;}
            elseif($sby=='sb_l'){$searchOrder = ' order by lTitle '.$orderBy;}
            elseif($sby=='sb_li'){$searchOrder = ' order by lCode '.$orderBy;}
            elseif($sby=='sb_lc'){$searchOrder = ' order by lLocation '.$orderBy;}
            else{$searchOrder=' order by bName, lTitle asc';}
        }
        else{
            $searchOrder=' order by bName, lTitle asc';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){
            $searchArray = array(
                'pc_br' =>array('t'=>'i','col'=>'bID'),
                'pc_ca' =>array('t'=>'i','col'=>'caID'),
                'pc_l'  =>'lTitle',
                'pc_li'  =>'lCode',
                'sb_lc' =>'lLocation'
            );
            $query=array();
            foreach($searchArray as $k=>$v){
                $q=$general->searchQueryCreate($k,$v);
                if(!empty($q['q'])){
                    $query[]=$q['q'];
                    $nLink[$q['u'][0]]=$q['u'][1];
                    $nLink['s']='s';
                }
            }
        }
        $nextLink = '';
        if(!empty($nLink)){
            foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}
        }
        if(isset($_GET['inactives_leg'])){
            if(empty($shInLg)){$general->redirect($pUrl,52,'Inactive ledger');}
            $query[]='IsActive=0';
            $query[]='bId in ('.implode(',',$shInLg).')';
        }
        else{
            $query[]='IsActive=1';
        }
        if(!empty($query)){$sQuery = ' and '. implode(' and ',$query);}
        else{$sQuery='';}
        $rowPP = 100;
        //        $rowPP = 50;
        $sqlQuery = "where lID > 0 ".$sQuery.' '.$searchOrder;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        $pageination= $general->pagination_init($general->table(123),$rowPP,$cp,$sqlQuery);
        $ledgers    = $db->selectAll($general->table(123),$sqlQuery.$pageination['limit']);
        $general->arrayContentShow($ledgers);
        $total      = $pageination['start'];
        $tUrl       = $pUrl.$nextLink;
        $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
    ?>
    <?php show_msg();?>
    <div class="col-lg-12 special_input">  
        <form action="" method="GET">
            <table class="table table-striped table-bordered only_show">
                <thead>
                    <tr>
                        <th style="width: 3%;">SN</th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Branch</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_li',$tUrl)?>">Ledger ID</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_ca',$tUrl)?>">Chart Accounts</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_l',$tUrl)?>">Ledger</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_lc',$tUrl)?>">Location</a></th>
                        <th>Edit</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tr>
                    <td>
                    <?php
                        if(isset($_GET['inactives_leg'])){ ?><input type="hidden" name="inactives_leg" value="1"><?php } ?>
                        <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                    </td>
                    <td><?php $erp->dropdownBranch('pc_br',$pbStatus,(isset($_GET['pc_br']))?$_GET['pc_br']:USER_BID,'search_select_drop','','','Select Branch');?> </td>
                    <td><input type="text" name="pc_li" value="<?=@$_GET['pc_li']?>" class="col-sm-10"></td>
                    <td><?php $db->dropdownInput(62,'pc_ca','caID','caTitle',@$_POST['pc_ca'],'search_select_drop');?></td>
                    <td><input type="text" name="pc_l" value="<?=@$_GET['pc_l']?>" class="col-sm-10"></td>
                    <td><input type="submit" name="s" class="btn btn-success" value="Search"></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <?php
                    foreach($ledgers as $c){
                    ?>
                    <tr>
                        <td><?=$total++?></td>
                        <td><?=$c['bName']?></td>
                        <td><a href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$c['lCode']?>"><?=$c['lCode']?></a></td>
                        <td><?=$c['caTitle']?></td>
                        <td><?=$c['lTitle']?></td>
                        <td><?=$c['lLocation']?></td>
                        <td><?php
                            if(in_array($c['bID'],$sbeStatus)){
                            ?><a href="<?=$pUrl?>&edit=<?=$c['lID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a><?php
                            }else{echo '&nbsp;';}
                        ?></td>
                        <td><?=$general->onclickChangeBTN($c['lID'],$general->checked(1,$c['IsActive']))?></td>
                    </tr>
                    <?php
                    }    
                ?>
            </table>
        </form>
        <div class="pagined_footer">
            <ul class="pagination">
                <?php
                    $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn');
                ?>
            </ul>
        </div>
    </div>
    <?php

        $general->onclickChangeJavaScript(64,'lID');
    }

?>