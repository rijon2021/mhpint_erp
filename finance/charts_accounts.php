<?php
    $aStatus=$db->permission(40,'all');
    $eStatus=$db->permission(41,'all');
    if(isset($_GET['edit'])){
        if($eStatus==false){$general->redirect($pUrl,array(59,$rModule['cmTitle']));}//edit
        $caID = intval($_GET['edit']);
        $ca = $db->get_rowData($general->table(62),'caID',$caID);
        if(empty($ca)){$general->redirect($pUrl,array(37,'Chart of Accounts'));}
        $general->arrayContentShow($ca);
        if(isset($_POST['edit'])){
            $name       =$_POST['name'];
            $ma_acc     =intval($_POST['ma_acc']);
            if(empty($name)){SetMessage(36,'Chart of Accounts Name');$error=__LINE__;}
            $ac=$db->get_rowData($general->table(61),'maID',$ma_acc);
            if(empty($ac)){SetMessage(63,'Master Account');$error=__LINE__;}
            //            if($erp->accColumnValidityCheck($column_type)==false){SetMessage(63,'Type');$error=__LINE__;}
            if(isset($_POST['c_port'])){$c_port=1;}else{$c_port=0;}

            if(!isset($error)){
                $data = array(
                    'caTitle'            => $name,
                    'maID'              => $ma_acc,
                    'caChashPortable'   => $c_port
                );
                $where=array('caID'=>$caID);
                $update=$db->update($general->table(62),$data,$where);
                if($update){$general->redirect($pUrl,29,'Chart of Accounts');}else{SetMessage(66);}
                //                    echo mysqli_error($GLOBALS['connection']);
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$ca['caTitle'],1=>'Edit');$general->breadcrumb($data);

        show_msg();
    ?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <form class="form-horizontal" method="POST">
            <script type="text/javascript">
                function master_accounts_column_type(currentValue){
                    var chType=new Array;
                    <?php
                        $acTypes=$db->selectAll($general->table(61),'where IsActive=1');
                        foreach($acTypes as $a){echo 'chType['.$a['maID'].']='.$a['maColumnType'].';';}
                    ?>
                    $('#column_type').val(chType[currentValue]);
                }
            </script>
            <table class="table table-bordered s_table" style="width:700px">
                <tr>
                    <td class="al_right">Chart of Accounts Name :</td>
                    <td>
                        <input type="text" value="<?=$ca['caTitle']?>" class="new_product_text" name="name" required="required">
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Master Account :</td>
                    <td><?php $db->dropdownInput(61,'ma_acc','maID','maTitle',$ca['maID'],'new_product_select','y','onchange="master_accounts_column_type(this.value)"');?></td>
                </tr>
                <tr>
                    <td class="al_right">Type</td>
                    <td><?php $erp->accColumnNameSelectOption($ca['maColumnType'],'column_type','new_product_select','disabled');?></td>
                </tr>
                <tr>
                    <td class="al_right"><label for="c_port">Cash portable :</label></td>
                    <td><input id="c_port" name="c_port" class="checkbox-inline" type="checkbox" value="1" <?=$general->checked(1,$ca['caChashPortable'])?>></td>
                </tr>
                <tr>
                    <td><input type="reset" class="btn btn-success pull-right" value="Reset"></td>
                    <td><input type="submit" name="edit" class="btn btn-info" value="Save"></td>
                </tr>
            </table>
        </form>
    </div>
    <?php
    }
    else{
        $nLink = array();
        if($aStatus==true){
            $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add Chart of Accounts</button></a>';
        }else{$addBtn='';}
        if(isset($_GET['add'])){$data = array($pUrl=>$rModule['cmTitle'],1=>'Add Charts Account');$general->breadcrumb($data,$addBtn);}
        else{$data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);}

        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_an'){$searchOrder = ' order by caTitle '.$orderBy;}
            elseif($sby=='sb_ma'){$searchOrder = ' order by maTitle '.$orderBy;}
            elseif($sby=='sb_cc'){$searchOrder = ' order by caCode '.$orderBy;}
            else{$searchOrder='';}
        }
        else{
            $searchOrder='';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){
            $searchArray = array(
                'pc_an' =>'caTitle',
                'pc_cc' =>'caCode',
                'pc_ma' =>'maID'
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
        if(!empty($query)){$sQuery = ' and '. implode(' and ',$query);}
        else{$sQuery='';}
        //        $rowPP = 100;
        $rowPP = 20;
        $sqlQuery = "where caID > 0 ".$sQuery.' '.$searchOrder;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        $pageination= $general->pagination_init($general->table(121),$rowPP,$cp,$sqlQuery);
        $carts      = $db->selectAll($general->table(121),$sqlQuery.$pageination['limit']);
        $general->arrayContentShow($carts);
        $total      = $pageination['start'];
        $tUrl       = $pUrl.$nextLink;
        $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
        if(isset($_GET['add'])){
            if($aStatus==false){$general->redirect($pUrl,array(82,$rModule['cmTitle']));}//add
            if(isset($_POST['add'])){
                $name       =$_POST['name'];
                $maID     =intval($_POST['ma_acc']);
                if(empty($name)){SetMessage(36,'Chart of Accounts Name');$error=__LINE__;}
                $m=$db->get_rowData($general->table(61),'maID',$maID);
                if(empty($m)){SetMessage(63,'Master Account');$error=__LINE__;}
                if(isset($_POST['c_port'])){$c_port=1;}else{$c_port=0;}
                if(!isset($error)){
                    $caCode=$db->get_data($general->table(61),'maID',$maID,'maCurrentID');
                }
                if(!isset($error)){
                    $db->transactionStart();
                    $data = array(
                        'caTitle'           => $name,
                        'caCode'            => $caCode,
                        'maID'              => $maID,
                        'maColumnType'      => $m['maColumnType'],
                        'caChashPortable'   => $c_port
                    );
                    $insert=$db->insert($general->table(62),$data);
                    if($insert){
                        $caCode++;
                        $data=array('maCurrentID'=>$caCode);
                        $where=array('maID'=>$maID);
                        $update=$db->update($general->table(61),$data,$where);
                        if($update==false){$error=__LINE__;SetMessage(66);}
                    }else{SetMessage(66);$error=__LINE__;}
                    if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}
                    mysqli_query($GLOBALS['connection'],$ac);
                }
                if(!isset($error)){$general->redirect($pUrl,29,'Chart Accounts');}
            }
            show_msg();
        ?> 
        <div class="col-sm-12" style="margin-bottom: 10px;">
            <script type="text/javascript">
                function master_accounts_column_type(currentValue){
                    var chType=new Array;
                    <?php
                        $acTypes=$db->selectAll($general->table(61),'where IsActive=1');
                        foreach($acTypes as $a){echo 'chType['.$a['maID'].']='.$a['maColumnType'].';';}
                    ?>
                    $('#column_type').val(chType[currentValue]);
                }
            </script>
            <form class="form-horizontal" method="POST">
                <table class="table table-bordered s_table" style="width:700px">
                    <tr>
                        <td class="al_right">Chart of Accounts :</td>
                        <td>
                            <input type="text" value="<?=@$_POST['name']?>" class="new_product_text" name="name" required="required">
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">Master Account :</td>
                        <td><?php $db->dropdownInput(61,'ma_acc','maID','maTitle',@$_POST['ac_type'],'new_product_select','y','onchange="master_accounts_column_type(this.value)"');?></td>
                    </tr>
                    <tr>
                        <td class="al_right">Type</td>
                        <td><?php $erp->accColumnNameSelectOption(@$_POST['column_type'],'column_type','new_product_select','disabled');?></td>
                    </tr>
                    <tr>
                        <td class="al_right"><label for="c_port">Cash portable :</label></td>
                        <td><input id="c_port" name="c_port" class="checkbox-inline" type="checkbox" value="1"></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="add" class="btn btn-info" value="Save"></td>
                    </tr>
                </table>
            </form>
        </div>
        <?php
        }
    ?>
    <?php show_msg();?>
    <div class="col-lg-12 special_input">  
        <form action="" method="GET">
            <table class="table table-striped table-bordered only_show">
                <thead>
                    <tr>
                        <th style="width: 3%;">SN</th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_an',$tUrl)?>">Chart Account Name</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_cc',$tUrl)?>">CA Code</a></th>
                        <th><a href="<?=$general->sorting($sby,$ord,'sb_ma',$tUrl)?>">Master account</a></th>
                        <th>Column Type</th>
                        <th>Portable</th>
                        <?php if($eStatus==true){ ?><th>Edit</th><th>Status</th><?php } ?>

                    </tr>
                </thead>
                <tr>
                    <td>
                        <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                    </td>
                    <td><input type="text" name="pc_cc" value="<?=@$_GET['pc_cc']?>" class="col-sm-10"></td>
                    <td><input type="text" name="pc_an" value="<?=@$_GET['pc_an']?>" class="col-sm-10"></td>
                    <td><?php $db->dropdownInput(61,'pc_ma','maID','maTitle',@$_POST['pc_at'],'new_product_select');?></td>
                    <td>&nbsp;</td>
                    <?php if($eStatus==true){ ?>
                        <td>&nbsp;</td><td>&nbsp;</td><?php } ?>
                    <td><input type="submit" name="s" class="btn btn-success" value="Search"></td>
                </tr>
                <?php
                    foreach($carts as $c){
                    ?>
                    <tr>
                        <td><?=$total++?></td>
                        <td><?=$c['caTitle']?></td>
                        <td><?=$c['caCode']?></td>
                        <td><?=$c['maTitle']?></td>
                        <td><?=$erp->accColumnNameById($c['maColumnType'])?></td>
                        <td><?=$c['portabol']?></td>
                        <?php if($eStatus==true){ ?>
                            <td><a href="<?=$pUrl?>&edit=<?=$c['caID']?>">
                                    <i class="ace-icon fa fa-pencil bigger-120"></i>
                                </a>
                            </td>
                            <td><?=$general->onclickChangeBTN($c['caID'],$general->checked(1,$c['IsActive']))?></td>
                            <?php } ?>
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

        $general->onclickChangeJavaScript(62,'caID');
    }

?>