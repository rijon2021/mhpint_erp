<?php
    $tPTbl = 114;
    $sbStatus=$db->modulePermission(73,'bID');
    $sbeStatus = $db->permission(39,'bID');


    if(isset($_GET['add'])){
        if($db->permission(30)==false){$general->redirect($pUrl,array(52,'Branche'));}
        $data = array($pUrl=>$rModule['cmTitle'],'1'=>'Add');$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $title        = $_POST['title'];

            if(empty($title)){ SetMessage(array(36,'Account Title'));$error=1;}
            $data = array(
                'eaTitle'         => $title,
            );

            if(!isset($error)){
                $insert=$db->insert($general->table($tPTbl),$data);
                if($insert){
                    $general->redirect($pUrl,array(29,$pageTitle));
                }
            }
        }
        show_msg();
    ?>
    <h2 class="sub-header">Expense account Add</h2>
    <div class="col-lg-5">
        <form method="post" action="" method="POST">
            <div class="control-group">
                <label class="control-label" for="title">Account Title : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="title" required="required" class="supplier_text_box" value="" name="title">
                </div>
            </div>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" name="add" value="Save" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </div> 
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['editxa'])){
        if($db->permission(34)==false){$general->redirect($pUrl,array(59,'Expense account'));}
        $eaID=intval($_GET['editxa']);
        $s = $db->get_rowData($general->table($tPTbl),'eaID',$eaID);
        if(empty($s)){$general->redirect($pUrl,37,'Expense account');}
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$s['eaTitle'],'1'=>'Edit');$general->breadcrumb($data);
        if(isset($_POST['edit'])){
            $title        = $_POST['eaTitle'];

            if(empty($title)){SetMessage(36,'Account Title'); $error = 1; }
            if(!isset($error)){
                $data = array(
                    'eaTitle'             => $title,
                );
                $where=array('eaID'=>$s['eaID']);
                $update = $db->update($general->table($tPTbl),$data,$where);
                if($update){$general->redirect($pUrl,30,'Expense account');}
            }
        }
        show_msg();
    ?>
    <h2 class="sub-header">Expense account Edit</h2>
    <div class="col-lg-12">
        <form method="post" action="" method="POST">
            <div class="control-group">
                <label class="control-label" for="branch_name">Account Title : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="title_name" required="required" class="supplier_text_box" value="<?=$s['eaTitle']?>" name="eaTitle">
                </div>
            </div>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" name="edit" value="Save" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        $bID=intval($_GET['edit']);
        $expID=intval($_GET['exp']);
        $b = $db->get_rowData($general->table(39),'bID',$bID);
        if(empty($b)){$general->redirect($pUrl,37,'Branch');}
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$b['bName'],'1'=>'Edit');$general->breadcrumb($data);
        $colTitle=$db->get_rowData($general->table(114),'eaID',$expID);
        if(isset($_POST['edit'])){
            $lID=$_POST['acc_ladger'];
            $l=$erp->accLedgerInfoByID($lID);
            if(empty($l)){SetMessage(63,'Ledger');$error=__LINE__;}
            elseif($l['bID']!=$bID){SetMessage(63,'Ledger');$error=__LINE__;}
            if(!isset($error)){
                $query='SELECT * FROM '.$general->table(115).' WHERE bID ='.$bID.' AND eaID ='.$expID;
                $ol=$db->fetchQuery($query);
                if (empty($ol)){
                    $data = array(
                        'bID'         => $bID,
                        'lID'         => $lID,
                        'eaID'         => $expID,
                    );
                    $insert=$db->insert($general->table(115),$data);
                    if($insert){
                        $general->redirect($pUrl,array(29,$pageTitle));
                    }
                }else{
                    $data = array( 'lID'=> $lID,);
                    $where=array(
                        'bID'       =>$bID,
                        'eaID'      => $expID
                    );
                    $update = $db->update($general->table(115),$data,$where);
                    if($update){$general->redirect($pUrl,array(30,$pageTitle));}
                }
            }
        }
        show_msg();
    ?>
    <div class="col-lg-12">
        <h2 class="sub-header"><?=$colTitle['eaTitle']?> Edit</h2>
        <input type="hidden" value="<?=$bID?>" id="acc_branch">
        <form method="post" action="" method="POST">
            <table>
                <tr>
                    <td>Branch</td>
                    <td><?=$b['bName']?></td>
                </tr>
                <tr>
                    <td>Chart Accounts</td>
                    <td>
                        <?php
                            $exld=$db->getRowData($general->table(115),' WHERE bID ='.$bID.' AND eaID ='.$expID);
                            $lID=$exld['lID'];
                            $cl=$erp->accLedgerInfoByID($lID);
                            $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$cl['caID'],'purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?>
                        <script type="text/javascript">
                            $(document).ready(function(){
                                acc_chart_accounts_change(<?=$lID?>);
                            });
                        </script>
                    </td>
                </tr>
                <tr>
                    <td>Ledger</td>
                    <td><select id="acc_ladger" name="acc_ladger" class="purchase_select_box search_select_drop"></select></td>
                </tr>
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
        if($db->permission(30)==true){ $addBtn = '<a href="'.$pUrl.'&add" class="btn btn-default">Add New</a>';}else{$addBtn='';}
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
    ?>
    <?php show_msg();?>
    <div class="table-responsive">
        <?php 
            $step       = $db->selectAll($general->table($tPTbl));
            $general->arrayContentShow($step); 
            $general->tableScrolScript();
        ?>
        <div class="col-lg-12">
            <form action="" method="GET">
                <table class="table table-hover only_show table_fixed_header auto_with">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Branch</th> 
                            <?php
                                foreach($step as $s){
                                ?><th class="nowrap"><a href="<?=$pUrl?>&editxa=<?=$s['eaID']?>"><?=$s['eaTitle']?></a>
                                </th> 
                                <?php
                                }
                            ?>  

                        </tr> 
                    </thead>
                    <?php 
                        $branches  = $db->selectAll($general->table(39),'where bID in ('.implode(',',$sbStatus).') order by bOrder asc');
                        $general->arrayContentShow($branches);
                        $total          = 1;
                        foreach($branches as $b){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$b['bName']?></td>
                            <?php
                                foreach($step as $s){
                                ?>
                                <td><a href="<?=$pUrl?>&edit=<?=$b['bID']?>&exp=<?=$s['eaID']?>">
                                        <?php
                                            $exld=$db->getRowData($general->table(115),' WHERE bID ='.$b['bID'].' AND eaID ='.$s['eaID']);
                                            $lID=$exld['lID'];   
                                            $ledger=$db->get_rowData($general->table(64),'lID',$lID);
                                            if(empty($ledger)){echo 'Add';}
                                            else{ echo $ledger['lTitle'];}
                                        ?>
                                    </a></td>
                                <?php
                                }
                            ?> 
                        </tr>
                        <?php
                        }    
                    ?>

                </table>
            </form>
        </div>
    </div>
    <?php
    }
?>
